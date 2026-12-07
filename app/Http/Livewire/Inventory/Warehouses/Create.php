<?php

namespace App\Http\Livewire\Inventory\Warehouses;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

// Models
use App\models\inventory\warehouse as Warehouse;
use App\User;
use App\models\country;
use App\models\governorate;
use App\models\city;
use App\models\area;

class Create extends Component
{
    // الأساسيات
    public $name = ['ar' => '', 'en' => ''];
    public $code;
    public $branch_id;
    public $status = 'active';
    public $warehouse_type = 'main';
    public $address = '';

    // العنوان
    public $country_id;
    public $governorate_id;
    public $city_id;
    public $area_id;

    // التصنيفات والمنتجات
    public $category_ids = [];
    public $product_ids = [];

    // المديرين
    public $managers = [];

    // القوائم
    public $branches = [];
    public $countries = [];
    public $governorates = [];
    public $cities = [];
    public $areas = [];
    public $categories = [];
    public $products = [];
    public $users = [];

    protected string $lang = 'ar';

    /* قواعد التحقق */
    protected function rules()
    {
        return [
            'name.ar'          => ['required', 'string', 'max:255'],
            'name.en'          => ['required', 'string', 'max:255'],
            'code'             => ['required', 'string', 'max:50', 'unique:warehouses,code'],
            'branch_id'        => ['nullable', 'integer', 'exists:branches,id'],
            'status'           => ['required', 'in:active,inactive'],
            'warehouse_type'   => ['required', 'in:main,sub'],
            'country_id'       => ['nullable', 'integer'],
            'governorate_id'   => ['nullable', 'integer'],
            'city_id'          => ['nullable', 'integer'],
            'area_id'          => ['nullable', 'integer'],
            'category_ids'     => ['array'],
            'product_ids'      => ['array'],
            'managers'         => ['array'],
        ];
    }

    /* Mount */
    public function mount()
    {
        $this->lang = app()->getLocale() ?? 'ar';

        $this->branches     = $this->mapTransName('branches');
        $this->countries    = $this->mapTransName('country');
        $this->categories   = $this->mapTransName('categories', 'label');
        $this->users        = User::select('id', 'name', 'email')->orderBy('name')->get();

        foreach ($this->users as $u) {
            $this->managers[$u->id] = [
                'assigned'     => false,
                'is_primary'   => false,
                'can_issue'    => false,
                'can_receive'  => false,
                'can_adjust'   => false,
                'can_report'   => false,
                'status'       => 'active',
                'notes'        => '',
            ];
        }
    }

    /* ترجمة اسم الجدول العام (يترك كما هو) */
    private function mapTransName(string $table, string $alias = 'label')
    {
        if (!Schema::hasTable($table)) return collect();

        $path = '$."'.$this->lang.'"';
        return DB::table($table)
            ->select([
                'id',
                DB::raw("IF(JSON_VALID(name), JSON_UNQUOTE(JSON_EXTRACT(name, '{$path}')), name) AS {$alias}")
            ])
            ->orderBy('id')
            ->get()
            ->map(fn($r) => (object)['id' => $r->id, 'label' => $r->{$alias} ?: '—']);
    }

    /* سلسلة العنوان */
    public function updatedCountryId()
    {
        $this->governorate_id = $this->city_id = $this->area_id = null;

        $this->governorates = $this->country_id
            ? $this->mapTransName('governorate', 'label')->where('id', '>', 0)->filter()
            : collect();

        $this->cities = $this->areas = collect();
    }

    public function updatedGovernorateId()
    {
        $this->city_id = $this->area_id = null;

        $this->cities = $this->governorate_id
            ? $this->mapTransName('city', 'label')->where('id', '>', 0)->filter()
            : collect();

        $this->areas = collect();
    }

    public function updatedCityId()
    {
        $this->area_id = null;

        $this->areas = $this->city_id
            ? $this->mapTransName('area', 'label')->where('id', '>', 0)->filter()
            : collect();
    }

    /* تحديث التصنيفات والمنتجات */
    public function updatedCategoryIds()
    {
        $ids = collect($this->category_ids ?? []);
        if ($ids->contains('__ALL__')) {
            $this->category_ids = ['__ALL__'];
            $this->products = $this->mapProducts();
            $this->product_ids = [];
        } else {
            $ids = $ids->filter(fn($v) => is_numeric($v))->map(fn($v) => (int)$v)->values();
            $this->category_ids = $ids->toArray();
            $this->products = $ids->isNotEmpty()
                ? $this->mapProducts($ids->toArray())
                : collect();
            $this->product_ids = [];
        }
    }

    /**
     * إحضار المنتجات مع اسم المنتج حسب اللغة المختارة:
     * - يفضّل name_ar / name_en من جدول products.
     * - ثم يحاول JSON name كـ fallback.
     * - التصنيف: يحاول name_ar / name_en من categories، ثم JSON name.
     * كما يتعامل مع غياب عمود products.category_id بالاعتماد على pivots.
     */
    private function mapProducts(?array $categoryIds = null)
    {
        if (!Schema::hasTable('products')) return collect();

        $q = DB::table('products as p');

        // اكتشاف العلاقة (عمود مباشر أو pivots)
        if (Schema::hasColumn('products', 'category_id')) {
            $q->leftJoin('categories as c', 'c.id', '=', 'p.category_id');
            if ($categoryIds && count($categoryIds)) {
                $q->whereIn('p.category_id', $categoryIds);
            }
        } elseif (Schema::hasTable('product_category')) {
            $q->leftJoin('product_category as pc', 'pc.product_id', '=', 'p.id')
              ->leftJoin('categories as c', 'c.id', '=', 'pc.category_id');
            if ($categoryIds && count($categoryIds)) {
                $q->whereIn('pc.category_id', $categoryIds);
            }
        } elseif (Schema::hasTable('category_product')) {
            $q->leftJoin('category_product as cp', 'cp.product_id', '=', 'p.id')
              ->leftJoin('categories as c', 'c.id', '=', 'cp.category_id');
            if ($categoryIds && count($categoryIds)) {
                $q->whereIn('cp.category_id', $categoryIds);
            }
        } else {
            // لا توجد علاقة واضحة — سيب التصنيف فارغ
            $q->leftJoin('categories as c', DB::raw('0'), '=', DB::raw('1'));
        }

        // ====== أعمدة الاسم حسب اللغة المختارة ======
        $locale = $this->lang === 'en' ? 'en' : 'ar';

        // اسم المنتج
        if (Schema::hasColumn('products', 'name_ar') && Schema::hasColumn('products', 'name_en')) {
            $productLabelExpr = "CASE WHEN '{$locale}'='ar' THEN p.name_ar ELSE p.name_en END";
        } else {
            // fallback JSON أو النص الخام
            $jsonPath = '$."'.$locale.'"';
            $productLabelExpr = "IF(JSON_VALID(p.name), JSON_UNQUOTE(JSON_EXTRACT(p.name, '{$jsonPath}')), p.name)";
        }

        // اسم التصنيف
        if (Schema::hasTable('categories')
            && Schema::hasColumn('categories', 'name_ar')
            && Schema::hasColumn('categories', 'name_en')) {
            $categoryLabelExpr = "CASE WHEN '{$locale}'='ar' THEN c.name_ar ELSE c.name_en END";
        } else {
            $jsonPath = '$."'.$locale.'"';
            $categoryLabelExpr = "IF(JSON_VALID(c.name), JSON_UNQUOTE(JSON_EXTRACT(c.name, '{$jsonPath}')), c.name)";
        }

        $q->select([
            'p.id',
            'p.code',
            DB::raw("$productLabelExpr AS label"),
            DB::raw("$categoryLabelExpr AS category_label"),
        ])->orderBy('p.id');

        return $q->get()
            ->map(fn($r) => (object)[
                'id'             => (int)$r->id,
                'label'          => $r->label ?: '—',
                'code'           => $r->code,
                'category_label' => $r->category_label,
            ])
            ->unique('id')
            ->values();
    }

    /* حفظ */
    public function save()
    {
        $this->validate();

        DB::beginTransaction();
        try {
            $warehouse = Warehouse::create([
                'name'           => $this->name,
                'code'           => Str::upper(trim((string)$this->code)),
                'branch_id'      => $this->branch_id ?: null,
                'status'         => $this->status,
                'warehouse_type' => $this->warehouse_type,
                'country_id'     => $this->country_id,
                'governorate_id' => $this->governorate_id,
                'city_id'        => $this->city_id,
                'area_id'        => $this->area_id,
            ]);

            // Pivot: categories
            if (Schema::hasTable('warehouse_category') && !empty($this->category_ids)) {
                $rows = [];
                $ts = now();
                $catIds = collect($this->category_ids)
                    ->filter(fn($v) => is_numeric($v))
                    ->map(fn($v) => (int)$v)
                    ->all();

                foreach ($catIds as $cid) {
                    $rows[] = [
                        'warehouse_id' => $warehouse->id,
                        'category_id'  => $cid,
                        'status'       => 'active',
                        'created_at'   => $ts,
                        'updated_at'   => $ts,
                    ];
                }
                if ($rows) DB::table('warehouse_category')->insert($rows);
            }

            // Pivot: products
            if (Schema::hasTable('warehouse_product') && !empty($this->product_ids)) {
                $rows = [];
                $ts = now();
                $prodIds = collect($this->product_ids)
                    ->filter(fn($v) => is_numeric($v))
                    ->map(fn($v) => (int)$v)
                    ->all();

                foreach ($prodIds as $pid) {
                    $rows[] = [
                        'warehouse_id' => $warehouse->id,
                        'product_id'   => $pid,
                        'status'       => 'active',
                        'created_at'   => $ts,
                        'updated_at'   => $ts,
                    ];
                }
                if ($rows) DB::table('warehouse_product')->insert($rows);
            }

            // Pivot: managers
            if (Schema::hasTable('warehouse_managers')) {
                $rows = [];
                $ts = now();

                foreach ($this->managers as $uid => $m) {
                    if (!data_get($m, 'assigned')) continue;
                    $rows[] = [
                        'warehouse_id' => $warehouse->id,
                        'user_id'      => (int)$uid,
                        'is_primary'   => (bool)data_get($m, 'is_primary', false),
                        'can_issue'    => (bool)data_get($m, 'can_issue', false),
                        'can_receive'  => (bool)data_get($m, 'can_receive', false),
                        'can_adjust'   => (bool)data_get($m, 'can_adjust', false),
                        'can_report'   => (bool)data_get($m, 'can_report', false),
                        'status'       => (string)data_get($m, 'status', 'active'),
                        'notes'        => (string)data_get($m, 'notes', ''),
                        'created_at'   => $ts,
                        'updated_at'   => $ts,
                    ];
                }
                if ($rows) DB::table('warehouse_managers')->insert($rows);
            }

            DB::commit();

            session()->flash('success', trans_or('pos.msg_created', '✅ تم إنشاء المخزن بنجاح'));
            return redirect()->route('inventory.warehouses.index');

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Warehouse Create failed', ['error' => $e->getMessage()]);
            session()->flash('error', '❌ حدث خطأ أثناء الحفظ: ' . $e->getMessage());
        }
    }

    /* Render */
    public function render()
    {
        return view('livewire.inventory.warehouses.create', [
            'branches'     => $this->branches,
            'countries'    => $this->countries,
            'governorates' => $this->governorates,
            'cities'       => $this->cities,
            'areas'        => $this->areas,
            'categories'   => $this->categories,
            'products'     => $this->products,
            'users'        => $this->users,
        ]);
    }
}
