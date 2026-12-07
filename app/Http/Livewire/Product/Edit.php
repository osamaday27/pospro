<?php

namespace App\Http\Livewire\Product;

use App\models\product\category;
use App\models\product\product;
use App\models\product\productunit;
use App\models\supplier\supplier;
use App\models\unit\unit;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    /** السجل الحالي */
    public product $record;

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

    /** الصلاحية */
    public $has_expiry = false;
    public $expiry_date; // 👈 تاريخ الصلاحية (YYYY-MM-DD)

    // الصورة
    public $image;       // TemporaryUploadedFile
    public $image_path;  // من DB (للمعاينة)

    // القوائم
    public $units = [];
    public $categories = [];
    public $suppliers = [];

    /**
     * مصفوفة الوحدات بحسب جدول product_units
     * level: small | medium | large
     */
    public $units_matrix = [
        'small'  => ['unit_id' => null, 'cost_price' => null, 'sale_price' => null, 'conversion_factor' => 1, 'is_default' => 0],
        'medium' => ['unit_id' => null, 'cost_price' => null, 'sale_price' => null, 'conversion_factor' => 1, 'is_default' => 0],
        'large'  => ['unit_id' => null, 'cost_price' => null, 'sale_price' => null, 'conversion_factor' => 1, 'is_default' => 0],
    ];

    // مستويات البيع والشراء
    public $sale_unit_level = 'small';
    public $purchase_unit_level = 'small';

    /** لتحميل القوائم */
    protected function loadLookups(): void
    {
        $locale = app()->getLocale() ?: 'ar';
        $this->units      = Unit::orderBy("name->$locale")->get(['id', 'name']);
        $this->categories = category::orderBy("name->$locale")->get(['id', 'name']);
        $this->suppliers  = supplier::orderBy("name->$locale")->get(['id', 'name']);
    }

    /**
     * ملاحظة مهمة:
     * في Livewire 2 يفضَّل استقبال الـ id ثم جلب السجل يدويًا.
     */
    public function mount(): void
    {
        // جرّب جلب المعرّف من باراميتر الراوت بأي اسم محتمل
        $id = request()->route('product')
            ?? request()->route('id')
            ?? request()->route('product_id');

        // لو رجع Model من الراوت (بعض التهيئات ترجع كائن)
        if (is_object($id) && $id instanceof \App\models\product\product) {
            $id = $id->id;
        }

        if (! is_numeric($id)) {
            abort(404, 'Product id is missing');
        }

        $this->record = product::findOrFail($id);

        $this->loadLookups();

        // تعبئة الحقول
        $p = $this->record;
        $this->code           = $p->code;
        $this->barcode        = $p->barcode;
        $this->name_ar        = (string) ($p->name_ar ?? '');
        $this->name_en        = (string) ($p->name_en ?? '');
        $this->description_ar = (string) ($p->description_ar ?? '');
        $this->description_en = (string) ($p->description_en ?? '');
        $this->category_id    = $p->department_id;
        $this->supplier_id    = $p->supplier_id;
        $this->status         = $p->status ?: 'active';

        // الصلاحية
        $this->has_expiry  = (bool) $p->has_expiry;
        $this->expiry_date = $p->expiry_date ? (string)$p->expiry_date : null; // 👈 قراءة التاريخ

        // الصورة
        $this->image_path = $p->image_path;

        // تحميل product_units
        $units = ProductUnit::where('product_id', $p->id)->get();
        foreach ($units as $u) {
            $lvl = $u->level; // small|medium|large
            if (isset($this->units_matrix[$lvl])) {
                $this->units_matrix[$lvl] = [
                    'unit_id'           => (int) $u->unit_id,
                    'cost_price'        => (float) $u->cost_price,
                    'sale_price'        => (float) $u->sale_price,
                    'conversion_factor' => (float) $u->conversion_factor,
                    'is_default'        => (int) $u->is_default,
                ];
            }
        }

        // تحديد مستويات البيع/الشراء الحالية
        $this->sale_unit_level     = $this->detectLevelByUnitId($p->sale_unit_id, $units) ?? 'small';
        $this->purchase_unit_level = $this->detectLevelByUnitId($p->purchase_unit_id, $units) ?? 'small';
    }

    /** قواعد التحقق (ديناميكية علشان الـ unique مع تجاهل الـ id الحالي) */
    protected function rules()
    {
        return [
            'code' => [
                'required', 'string', 'max:50',
                Rule::unique('products', 'code')->ignore($this->record->id),
            ],
            'barcode'        => 'nullable|string|max:50',
            'name_ar'        => 'required|string|max:255',
            'name_en'        => 'nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'category_id'    => 'nullable|exists:categories,id',
            'supplier_id'    => 'nullable|exists:suppliers,id',
            'status'         => 'required|in:active,inactive',

            // الصلاحية
            'has_expiry'   => 'boolean',
            // لو عايز تُلزم التاريخ عند التفعيل استبدل nullable بـ required_if:has_expiry,1
            'expiry_date'  => 'nullable|date|after_or_equal:today',

            // الصورة
            'image' => 'nullable|image|max:2048|mimes:jpg,jpeg,png,webp',

            // الوحدات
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

    /** عندما يُلغى خيار الصلاحية امسح التاريخ */
    public function updatedHasExpiry($value): void
    {
        if (! $value) {
            $this->expiry_date = null;
        }
    }

    /** معاونة: تحديد المستوى من unit_id داخل مجموعة ProductUnit */
    protected function detectLevelByUnitId($unitId, $units)
    {
        if (! $unitId) {
            return null;
        }
        foreach ($units as $row) {
            if ((int) $row->unit_id === (int) $unitId) {
                return $row->level;
            }
        }
        return null;
    }

    /** ضمان اختيار وحدات لمستويات البيع/الشراء */
    protected function ensureSalePurchaseLevels(): void
    {
        foreach ([$this->sale_unit_level, $this->purchase_unit_level] as $lvl) {
            if (empty($this->units_matrix[$lvl]['unit_id'])) {
                $this->addError('sale_purchase_mismatch', 'وحدة البيع/الشراء يجب أن تكون من الوحدات المحددة بالأعلى.');
            }
        }
    }

    /** تطبيع الأنواع قبل الحفظ */
    protected function normalizeMatrixForSave(): void
    {
        foreach (['small', 'medium', 'large'] as $lvl) {
            $row = (array) ($this->units_matrix[$lvl] ?? []);
            $this->units_matrix[$lvl] = [
                'unit_id'           => isset($row['unit_id']) && $row['unit_id'] !== '' ? (int) $row['unit_id'] : null,
                'cost_price'        => isset($row['cost_price']) && $row['cost_price'] !== '' ? (float) $row['cost_price'] : null,
                'sale_price'        => isset($row['sale_price']) && $row['sale_price'] !== '' ? (float) $row['sale_price'] : null,
                'conversion_factor' => isset($row['conversion_factor']) && $row['conversion_factor'] ? (float) $row['conversion_factor'] : 1.0,
                'is_default'        => ! empty($row['is_default']) ? 1 : 0,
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

    /** حفظ التعديلات */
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
        }

        $this->normalizeMatrixForSave();

        DB::transaction(function () use ($newImagePath) {
            $p = $this->record;

            // تحديث الحقول الأساسية
            $p->code            = $this->code;
            $p->barcode         = $this->barcode ?: null;
            $p->name_ar         = $this->name_ar;
            $p->name_en         = $this->name_en ?: null;
            $p->description_ar  = $this->description_ar ?: null;
            $p->description_en  = $this->description_en ?: null;
            $p->department_id   = $this->category_id ?: null;
            $p->supplier_id     = $this->supplier_id ?: null;
            $p->status          = $this->status;

            // الصلاحية
            $p->has_expiry  = $this->has_expiry ? 1 : 0;
            $p->expiry_date = $this->has_expiry ? ($this->expiry_date ?: null) : null; // 👈 حفظ/مسح التاريخ

            // الصورة
            if ($newImagePath) {
                $p->image_path = '/'.$newImagePath; // متوافق مع الواجهة الحالية
            }

            $p->save();

            // Upsert لصفوف product_units بحسب المستوى
            $createdLevels = [];
            foreach (['small', 'medium', 'large'] as $lvl) {
                $row = $this->units_matrix[$lvl];

                $existing = ProductUnit::where([
                    'product_id' => $p->id,
                    'level'      => $lvl,
                ])->first();

                if (empty($row['unit_id'])) {
                    if ($existing) {
                        $existing->delete();
                    }
                    continue;
                }

                $payload = [
                    'unit_id'           => $row['unit_id'],
                    'cost_price'        => $row['cost_price'] ?? 0,
                    'sale_price'        => $row['sale_price'] ?? 0,
                    'conversion_factor' => $row['conversion_factor'] ?? 1,
                    'is_default'        => (int) $row['is_default'],
                ];

                if ($existing) {
                    $existing->update($payload);
                } else {
                    ProductUnit::create($payload + [
                        'product_id' => $p->id,
                        'level'      => $lvl,
                    ]);
                }

                $createdLevels[$lvl] = $row['unit_id'];
            }

            // تحديث default/sale/purchase على المنتج
            $defaultUnitId = null;
            foreach (['small', 'medium', 'large'] as $lvl) {
                if (! empty($this->units_matrix[$lvl]['is_default']) && ! empty($createdLevels[$lvl])) {
                    $defaultUnitId = $createdLevels[$lvl];
                    break;
                }
            }
            if (! $defaultUnitId) {
                $defaultUnitId = $createdLevels['small']
                    ?? $createdLevels['medium']
                    ?? $createdLevels['large']
                    ?? null;
            }

            $p->default_unit_id  = $defaultUnitId;
            $p->sale_unit_id     = $createdLevels[$this->sale_unit_level]     ?? $defaultUnitId;
            $p->purchase_unit_id = $createdLevels[$this->purchase_unit_level] ?? $defaultUnitId;

            $p->save();
        });

        session()->flash('success', trans_or('pos.saved_success', 'تم التعديل بنجاح'));

        return redirect()->route('product.index');
    }

    public function render()
    {
        return view('livewire.product.edit', [
            'categories' => $this->categories,
            'units'      => $this->units,
            'suppliers'  => $this->suppliers,
            'product'    => $this->record,
        ]);
    }
}
