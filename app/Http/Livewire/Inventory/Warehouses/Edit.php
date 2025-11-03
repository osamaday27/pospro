<?php

namespace App\Http\Livewire\Inventory\Warehouses;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\models\inventory\warehouse as Warehouse;
use App\User;

class Edit extends Component
{
    public int $warehouse_id;

    // الحقول الأساسية
    public array $name = ['ar' => '', 'en' => ''];
    public string $code = '';
    public $branch_id;
    public string $status = 'active';
    public string $warehouse_type = 'main';

    // العنوان
    public $country_id;
    public $governorate_id;
    public $city_id;
    public $area_id;

    // العلاقات
    public array $category_ids = [];
    public array $product_ids = [];

    // المديرين
    public array $managers = [];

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

    protected function rules(): array
    {
        return [
            'name.ar'        => ['required', 'string', 'max:255'],
            'name.en'        => ['nullable', 'string', 'max:255'],
            'code'           => ['required', 'string', 'max:50', 'unique:warehouses,code,' . $this->warehouse_id],
            'branch_id'      => ['nullable', 'integer', 'exists:branches,id'],
            'status'         => ['required', 'in:active,inactive'],
            'warehouse_type' => ['required', 'in:main,sub'],
            'country_id'     => ['nullable', 'integer', 'exists:country,id'],
            'governorate_id' => ['nullable', 'integer', 'exists:governorate,id'],
            'city_id'        => ['nullable', 'integer', 'exists:city,id'],
            'area_id'        => ['nullable', 'integer', 'exists:area,id'],
        ];
    }

    /** تحميل البيانات */
    public function mount(int $id): void
    {
        $this->lang = app()->getLocale() ?: 'ar';
        $this->warehouse_id = $id;

        /** @var Warehouse $wh */
        $wh = Warehouse::findOrFail($id);

        // البيانات الأساسية
        $decoded = is_string($wh->name) ? json_decode($wh->name, true) : (is_array($wh->name) ? $wh->name : null);
        $this->name         = $decoded ?: ['ar' => (string)$wh->name, 'en' => (string)$wh->name];
        $this->code         = (string)$wh->code;
        $this->branch_id    = $wh->branch_id;
        $this->status       = $wh->status ?? 'active';
        $this->warehouse_type = $wh->warehouse_type ?? 'main';
        $this->country_id   = $wh->country_id;
        $this->governorate_id = $wh->governorate_id;
        $this->city_id      = $wh->city_id;
        $this->area_id      = $wh->area_id;

        // القوائم الثابتة
        $this->branches   = $this->mapNames('branches');
        $this->countries  = $this->mapNames('country');
        $this->categories = $this->mapNames('categories');

        // تحميل سلاسل العنوان
        $this->updatedCountryId();
        $this->updatedGovernorateId();
        $this->updatedCityId();

        // العلاقات الحالية
        $this->category_ids = DB::table('warehouse_category')
            ->where('warehouse_id', $id)
            ->pluck('category_id')
            ->toArray();

        $this->product_ids = DB::table('warehouse_product')
            ->where('warehouse_id', $id)
            ->pluck('product_id')
            ->toArray();

        // المنتجات المفلترة
        $this->products = $this->loadProducts($this->category_ids);

        // المستخدمون والمديرون
        $this->users = User::select('id', 'name')->orderBy('name')->get();
        foreach ($this->users as $u) {
            $this->managers[$u->id] = [
                'assigned'   => false,
                'is_primary' => false,
                'can_issue'  => false,
                'can_receive'=> false,
                'can_adjust' => false,
                'can_report' => false,
                'status'     => 'active',
                'notes'      => '',
            ];
        }
        $managers = DB::table('warehouse_managers')->where('warehouse_id', $id)->get();
        foreach ($managers as $m) {
            $this->managers[$m->user_id] = [
                'assigned'   => true,
                'is_primary' => (bool)$m->is_primary,
                'can_issue'  => (bool)$m->can_issue,
                'can_receive'=> (bool)$m->can_receive,
                'can_adjust' => (bool)$m->can_adjust,
                'can_report' => (bool)$m->can_report,
                'status'     => (string)$m->status,
                'notes'      => (string)$m->notes,
            ];
        }
    }

    /* ===== Helpers: اختيار تعبير الاسم حسب اللغة ===== */

    /** اسم ذو أفضلية name_ar/name_en ثم JSON name ثم النص الخام */
    private function nameExpr(string $tableAliasWithDot): string
    {
        // example: "p." or "c."
        $prefix = rtrim($tableAliasWithDot, '.').'.';
        $locale = ($this->lang === 'en') ? 'en' : 'ar';

        $table = null;
        if (str_starts_with($prefix, 'p.')) $table = 'products';
        elseif (str_starts_with($prefix, 'c.')) $table = 'categories';
        elseif (str_starts_with($prefix, 'branches')) $table = 'branches'; // not used here
        // generic: try columns on the underlying table name if known

        $hasAr = $table ? Schema::hasColumn($table, 'name_ar') : false;
        $hasEn = $table ? Schema::hasColumn($table, 'name_en') : false;

        if ($hasAr && $hasEn) {
            return "CASE WHEN '{$locale}'='ar' THEN {$prefix}name_ar ELSE {$prefix}name_en END";
        }

        $jsonPath = '$."'.$locale.'"';
        return "IF(JSON_VALID({$prefix}name), JSON_UNQUOTE(JSON_EXTRACT({$prefix}name, '{$jsonPath}')), {$prefix}name)";
    }

    /** نفس منطق nameExpr لكن لجدول عام (countries/governorate/city/area/categories/branches) */
    private function genericNameExpr(string $table): string
    {
        $locale = ($this->lang === 'en') ? 'en' : 'ar';

        if (Schema::hasColumn($table, 'name_ar') && Schema::hasColumn($table, 'name_en')) {
            return "CASE WHEN '{$locale}'='ar' THEN name_ar ELSE name_en END";
        }

        $jsonPath = '$."'.$locale.'"';
        return "IF(JSON_VALID(name), JSON_UNQUOTE(JSON_EXTRACT(name, '{$jsonPath}')), name)";
    }

    /* ====== قوائم الأسماء (تفضيل name_ar/en) ====== */
    private function mapNames(string $table): array
    {
        if (!Schema::hasTable($table)) return [];
        $expr = $this->genericNameExpr($table);

        return DB::table($table)
            ->select('id', DB::raw("$expr AS label"))
            ->orderBy('id')
            ->get()
            ->map(fn($r) => ['id' => (int)$r->id, 'label' => (string)($r->label ?? '—')])
            ->toArray();
    }

    private function mapNamesFiltered(string $table, string $col, $value): array
    {
        if (!Schema::hasTable($table)) return [];
        $expr = $this->genericNameExpr($table);

        return DB::table($table)
            ->where($col, $value)
            ->select('id', DB::raw("$expr AS label"))
            ->orderBy('id')
            ->get()
            ->map(fn($r) => ['id' => (int)$r->id, 'label' => (string)($r->label ?? '—')])
            ->toArray();
    }

    /* ====== تحميل المنتجات مع دعم pivots و name_ar/en ====== */
    private function loadProducts(array $categoryIds = []): array
    {
        if (!Schema::hasTable('products')) return [];

        $q = DB::table('products as p');

        // انضمام التصنيفات: عمود مباشر أو pivots
        if (Schema::hasColumn('products', 'category_id')) {
            $q->leftJoin('categories as c', 'c.id', '=', 'p.category_id');
            if ($categoryIds && !in_array('__ALL__', $categoryIds)) {
                $q->whereIn('p.category_id', array_map('intval', $categoryIds));
            }
        } elseif (Schema::hasTable('product_category')) {
            $q->leftJoin('product_category as pc', 'pc.product_id', '=', 'p.id')
              ->leftJoin('categories as c', 'c.id', '=', 'pc.category_id');
            if ($categoryIds && !in_array('__ALL__', $categoryIds)) {
                $q->whereIn('pc.category_id', array_map('intval', $categoryIds));
            }
        } elseif (Schema::hasTable('category_product')) {
            $q->leftJoin('category_product as cp', 'cp.product_id', '=', 'p.id')
              ->leftJoin('categories as c', 'c.id', '=', 'cp.category_id');
            if ($categoryIds && !in_array('__ALL__', $categoryIds)) {
                $q->whereIn('cp.category_id', array_map('intval', $categoryIds));
            }
        } else {
            // لا توجد علاقة — نترك category_label فارغًا
            $q->leftJoin('categories as c', DB::raw('0'), '=', DB::raw('1'));
        }

        $productLabelExpr  = $this->nameExpr('p.');
        $categoryLabelExpr = $this->nameExpr('c.');

        $rows = $q->select([
                'p.id',
                'p.code',
                DB::raw("$productLabelExpr AS label"),
                DB::raw("$categoryLabelExpr AS category_label"),
            ])
            ->orderBy('p.id')
            ->get();

        return $rows->map(fn($r) => [
            'id'             => (int)$r->id,
            'code'           => $r->code,
            'label'          => (string)($r->label ?? '—'),
            'category_label' => (string)($r->category_label ?? ''),
        ])->unique('id')->values()->toArray();
    }

    /* ====== سلاسل العنوان ====== */
    public function updatedCountryId(): void
    {
        $this->governorate_id = $this->city_id = $this->area_id = null;
        $this->governorates = $this->country_id
            ? $this->mapNamesFiltered('governorate', 'country_id', $this->country_id)
            : [];
        $this->cities = $this->areas = [];
    }

    public function updatedGovernorateId(): void
    {
        $this->city_id = $this->area_id = null;
        $this->cities = $this->governorate_id
            ? $this->mapNamesFiltered('city', 'governorate_id', $this->governorate_id)
            : [];
        $this->areas = [];
    }

    public function updatedCityId(): void
    {
        $this->area_id = null;
        $this->areas = $this->city_id
            ? $this->mapNamesFiltered('area', 'city_id', $this->city_id)
            : [];
    }

    /* ====== عند تغيير الفئات ====== */
    public function updatedCategoryIds(): void
    {
        if (in_array('__ALL__', $this->category_ids, true)) {
            $this->category_ids = ['__ALL__'];
            $this->products = $this->loadProducts();
        } else {
            $catIds = array_values(array_map('intval', array_filter($this->category_ids, 'is_numeric')));
            $this->products = $this->loadProducts($catIds);
        }
        $this->product_ids = [];
    }

    /* ====== حفظ ====== */
    public function save()
    {
        $this->validate();
        DB::beginTransaction();
        try {
            $wh = Warehouse::findOrFail($this->warehouse_id);

            $wh->update([
                'name'           => json_encode($this->name, JSON_UNESCAPED_UNICODE),
                'code'           => Str::upper($this->code),
                'branch_id'      => $this->branch_id,
                'status'         => $this->status,
                'warehouse_type' => $this->warehouse_type,
                'country_id'     => $this->country_id,
                'governorate_id' => $this->governorate_id,
                'city_id'        => $this->city_id,
                'area_id'        => $this->area_id,
            ]);

            // تحديث التصنيفات
            DB::table('warehouse_category')->where('warehouse_id', $wh->id)->delete();
            foreach (array_filter($this->category_ids, 'is_numeric') as $cid) {
                DB::table('warehouse_category')->insert([
                    'warehouse_id' => $wh->id,
                    'category_id'  => (int)$cid,
                    'status'       => 'active',
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }

            // تحديث المنتجات
            DB::table('warehouse_product')->where('warehouse_id', $wh->id)->delete();
            foreach (array_filter($this->product_ids, 'is_numeric') as $pid) {
                DB::table('warehouse_product')->insert([
                    'warehouse_id' => $wh->id,
                    'product_id'   => (int)$pid,
                    'status'       => 'active',
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }

            // تحديث المديرين
            DB::table('warehouse_managers')->where('warehouse_id', $wh->id)->delete();
            foreach ($this->managers as $uid => $m) {
                if (!data_get($m, 'assigned')) continue;
                DB::table('warehouse_managers')->insert([
                    'warehouse_id' => $wh->id,
                    'user_id'      => (int)$uid,
                    'is_primary'   => (bool)data_get($m, 'is_primary', false),
                    'can_issue'    => (bool)data_get($m, 'can_issue', false),
                    'can_receive'  => (bool)data_get($m, 'can_receive', false),
                    'can_adjust'   => (bool)data_get($m, 'can_adjust', false),
                    'can_report'   => (bool)data_get($m, 'can_report', false),
                    'status'       => (string)data_get($m, 'status', 'active'),
                    'notes'        => (string)data_get($m, 'notes', ''),
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }

            DB::commit();
            session()->flash('success', '✅ تم تعديل بيانات المخزن بنجاح.');
            return redirect()->route('inventory.warehouses.index');

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Warehouse update failed', ['err' => $e->getMessage()]);
            session()->flash('error', '❌ حدث خطأ أثناء التحديث: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.inventory.warehouses.edit');
    }
}
