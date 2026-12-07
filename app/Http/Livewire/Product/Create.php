<?php

namespace App\Http\Livewire\Product;

use App\models\product\category;
use App\models\product\product;
use App\models\product\productunit;
use App\models\supplier\supplier;
use App\models\unit\unit;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    // الحقول الأساسية (مطابقة لجدول products)
    public $code;
    public $barcode;
    public $name_ar = '';
    public $name_en = '';
    public $description_ar = '';
    public $description_en = '';
    public $category_id;
    public $supplier_id;
    public $status = 'active';
    public $has_expiry = false;
    public $expiry_date; // 👈 جديد

    // الصورة
    public $image;       // TemporaryUploadedFile
    public $image_path;  // للمعاينة بعد الرفع

    // القوائم
    public $units = [];
    public $categories = [];
    public $suppliers = [];

    /**
     * مصفوفة الوحدات بحسب جدول product_units
     * level: small | medium | large
     */
    public $units_matrix = [
        'small'  => ['unit_id' => null, 'cost_price' => null, 'sale_price' => null, 'conversion_factor' => 1, 'is_default' => 1],
        'medium' => ['unit_id' => null, 'cost_price' => null, 'sale_price' => null, 'conversion_factor' => 1, 'is_default' => 0],
        'large'  => ['unit_id' => null, 'cost_price' => null, 'sale_price' => null, 'conversion_factor' => 1, 'is_default' => 0],
    ];

    // مستويات البيع والشراء
    public $sale_unit_level = 'small';
    public $purchase_unit_level = 'small';

    protected function rules()
    {
        return [
            'code'    => ['required','string','max:50', Rule::unique('products','code')],
            'barcode'        => 'nullable|string|max:50',
            'name_ar'        => 'required|string|max:255',
            'name_en'        => 'nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'category_id'    => 'nullable|exists:categories,id',
            'supplier_id'    => 'nullable|exists:suppliers,id',
            'status'         => 'required|in:active,inactive',

            'has_expiry'     => 'boolean',
            // إن أردت إلزامه فقط عند التفعيل: استبدل nullable بـ required_if:has_expiry,1
            'expiry_date'    => 'nullable|date|after_or_equal:today',

            'image'          => 'nullable|image|max:2048|mimes:jpg,jpeg,png,webp',

            'units_matrix.small.unit_id'   => 'nullable|integer|exists:unit,id',
            'units_matrix.medium.unit_id'  => 'nullable|integer|exists:unit,id',
            'units_matrix.large.unit_id'   => 'nullable|integer|exists:unit,id',
            'units_matrix.*.cost_price'        => 'nullable|numeric|min:0',
            'units_matrix.*.sale_price'        => 'nullable|numeric|min:0',
            'units_matrix.*.conversion_factor' => 'nullable|numeric|min:1',
            'units_matrix.*.is_default'        => 'boolean',

            'sale_unit_level'     => 'required|in:small,medium,large',
            'purchase_unit_level' => 'required|in:small,medium,large',
        ];
    }

    protected $messages = [
        'code.required'   => 'كود الصنف مطلوب.',
        'code.unique'     => 'كود الصنف مستخدم من قبل.',
        'name_ar.required'=> 'الاسم بالعربية مطلوب.',
        'expiry_date.after_or_equal' => 'تاريخ الانتهاء يجب أن يكون اليوم أو بعده.',
        'units_matrix.*.unit_id.exists' => 'الوحدة المختارة غير موجودة.',
        'units_matrix.*.conversion_factor.min' => 'معامل التحويل يجب ألا يقل عن 1.',
    ];

    protected function loadLookups(): void
    {
        $locale = app()->getLocale() ?: 'ar';
        $this->units      = Unit::orderBy("name->$locale")->get(['id','name']);
        $this->categories = category::orderBy("name->$locale")->get(['id','name']);
        $this->suppliers  = supplier::orderBy("name->$locale")->get(['id','name']);
    }

    public function mount(): void
    {
        $this->loadLookups();
        $this->status = 'active';
        $this->has_expiry = false;
        $this->expiry_date = null; // 👈
        $this->sale_unit_level = 'small';
        $this->purchase_unit_level = 'small';
    }

    public function removeImage(): void
    {
        $this->image = null;
        $this->image_path = null;
    }

    // عند إلغاء الصلاحية امسح التاريخ
    public function updatedHasExpiry($value): void
    {
        if (!$value) {
            $this->expiry_date = null;
        }
    }

    /** ضمان أن مستويات البيع/الشراء تم اختيار وحدات لها */
    protected function ensureSalePurchaseLevels(): void
    {
        foreach ([$this->sale_unit_level, $this->purchase_unit_level] as $lvl) {
            if (empty($this->units_matrix[$lvl]['unit_id'])) {
                $this->addError('sale_purchase_mismatch', 'وحدة البيع/الشراء يجب أن تكون من الوحدات المحددة بالأعلى.');
            }
        }
    }

    /** ضبط الأنواع قبل الحفظ */
    protected function normalizeMatrixForSave(): void
    {
        foreach (['small','medium','large'] as $lvl) {
            $row = (array) ($this->units_matrix[$lvl] ?? []);
            $this->units_matrix[$lvl] = [
                'unit_id'           => isset($row['unit_id']) && $row['unit_id'] !== '' ? (int) $row['unit_id'] : null,
                'cost_price'        => isset($row['cost_price']) && $row['cost_price'] !== '' ? (float) $row['cost_price'] : null,
                'sale_price'        => isset($row['sale_price']) && $row['sale_price'] !== '' ? (float) $row['sale_price'] : null,
                'conversion_factor' => isset($row['conversion_factor']) && $row['conversion_factor'] ? (float) $row['conversion_factor'] : 1.0,
                'is_default'        => !empty($row['is_default']) ? 1 : 0,
            ];
        }

        // تأكد أن هناك افتراضي واحد على الأقل
        if (
            ($this->units_matrix['small']['is_default'] +
             $this->units_matrix['medium']['is_default'] +
             $this->units_matrix['large']['is_default']) === 0
        ) {
            $this->units_matrix['small']['is_default'] = 1;
        }
    }

    public function save()
    {
        $this->validate();
        $this->ensureSalePurchaseLevels();
        if ($this->getErrorBag()->has('sale_purchase_mismatch')) {
            return;
        }

        $newImagePath = null;
        if ($this->image) {
            $newImagePath = $this->image->store('products', 'public'); // storage/app/public/products
            $this->image_path = '/'.$newImagePath; // للمعاينة بعد الحفظ
        }

        $this->normalizeMatrixForSave();

        DB::transaction(function () use ($newImagePath) {
            // إنشاء المنتج
            $p = new product();

            $p->code            = $this->code;
            $p->barcode         = $this->barcode ?: null;
            $p->name_ar         = $this->name_ar;
            $p->name_en         = $this->name_en ?: null;
            $p->description_ar  = $this->description_ar ?: null;
            $p->description_en  = $this->description_en ?: null;

            $p->department_id   = $this->category_id ?: null; // map category_id -> department_id
            $p->supplier_id     = $this->supplier_id ?: null;

            $p->status          = $this->status;
            $p->has_expiry      = $this->has_expiry ? 1 : 0;
            $p->expiry_date     = $this->has_expiry ? ($this->expiry_date ?: null) : null; // 👈 حفظ التاريخ

            if ($newImagePath) {
                $p->image_path = '/'.$newImagePath; // يتوافق مع index/edit
            }

            $p->save();

            // إنشاء/تحديث product_units
            $createdLevels = [];
            foreach (['small','medium','large'] as $lvl) {
                $row = $this->units_matrix[$lvl];

                if (empty($row['unit_id'])) {
                    continue;
                }

                ProductUnit::create([
                    'product_id'        => $p->id,
                    'unit_id'           => $row['unit_id'],
                    'level'             => $lvl, // small|medium|large
                    'cost_price'        => $row['cost_price'] ?? 0,
                    'sale_price'        => $row['sale_price'] ?? 0,
                    'conversion_factor' => $row['conversion_factor'] ?? 1,
                    'is_default'        => (int)$row['is_default'],
                ]);

                $createdLevels[$lvl] = $row['unit_id'];
            }

            // تحديد default/sale/purchase unit ids على المنتج
            $defaultUnitId = null;
            foreach (['small','medium','large'] as $lvl) {
                if (!empty($this->units_matrix[$lvl]['is_default']) && !empty($createdLevels[$lvl])) {
                    $defaultUnitId = $createdLevels[$lvl];
                    break;
                }
            }
            if (!$defaultUnitId) {
                $defaultUnitId = $createdLevels['small']
                    ?? $createdLevels['medium']
                    ?? $createdLevels['large']
                    ?? null;
            }

            $p->default_unit_id  = $defaultUnitId;
            // لو المستوى المختار مفيهوش unit_id، هنfallback للـ default
            $p->sale_unit_id     = $createdLevels[$this->sale_unit_level]     ?? $defaultUnitId;
            $p->purchase_unit_id = $createdLevels[$this->purchase_unit_level] ?? $defaultUnitId;

            $p->save();
        });

        session()->flash('success', trans_or('pos.saved_success', 'تم الحفظ بنجاح'));
        return redirect()->route('product.index');
    }

    public function render()
    {
        return view('livewire.product.create', [
            'categories' => $this->categories,
            'units'      => $this->units,
            'suppliers'  => $this->suppliers,
        ]);
    }
}
