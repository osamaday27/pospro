<?php

namespace App\Http\Livewire\Inventory\Warehouses;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\models\inventory\warehouse as Warehouse;

class Show extends Component
{
    public Warehouse $wh;
    public array $stats = ['categories' => 0, 'products' => 0];
    public string $branchLabel = '';

    public array $address = [
        'country'     => null,
        'governorate' => null,
        'city'        => null,
        'area'        => null,
    ];

    public $managers;
    public $products;
    public array $categoryLabels = [];

    protected string $lang = 'ar';

    public function mount(Warehouse $warehouse): void
    {
        $this->lang = app()->getLocale() ?: 'ar';

        $this->wh = $warehouse->loadMissing('branch');
        $this->branchLabel = $this->label(optional($this->wh->branch)->name);

        // 🗺 العنوان
        $this->address['country']     = $this->label(optional(DB::table('country')->find($this->wh->country_id))->name ?? null);
        $this->address['governorate'] = $this->label(optional(DB::table('governorate')->find($this->wh->governorate_id))->name ?? null);
        $this->address['city']        = $this->label(optional(DB::table('city')->find($this->wh->city_id))->name ?? null);
        $this->address['area']        = $this->label(optional(DB::table('area')->find($this->wh->area_id))->name ?? null);

        // 👥 المسئولون
        $this->managers = DB::table('warehouse_managers as wm')
            ->leftJoin('users as u', 'u.id', '=', 'wm.user_id')
            ->where('wm.warehouse_id', $this->wh->id)
            ->select([
                'wm.user_id',
                DB::raw('COALESCE(u.name, CONCAT("#", wm.user_id)) as user_name'),
                'wm.is_primary',
                'wm.can_issue',
                'wm.can_receive',
                'wm.can_adjust',
                'wm.can_report',
                'wm.status',
                'wm.notes',
            ])
            ->orderBy('u.name')
            ->get();

        // 🧩 الأقسام (للإحصائيات/الشارات)
        $cats = DB::table('warehouse_category as wc')
            ->join('categories as c', 'c.id', '=', 'wc.category_id')
            ->where('wc.warehouse_id', $this->wh->id)
            ->select('c.id', 'c.name') // مش مشكلة لو name مش موجود هنا — دا بس للعدّاد والشارات
            ->get();

        $this->categoryLabels = $cats->map(fn($r) => $this->label($r->name))->filter()->values()->all();

        // 📦 المنتجات
        $columns = [
            'p.id',
            'p.code',
        ];
        if (Schema::hasColumn('products', 'image_path')) $columns[] = 'p.image_path';
        if (Schema::hasColumn('products', 'image_url'))  $columns[] = 'p.image_url';
        if (Schema::hasColumn('products', 'unit_key'))   $columns[] = 'p.unit_key';

        $productNameExpr = $this->flexNameExpr('p.', 'products');

        $query = DB::table('warehouse_product as wp')
            ->join('products as p', 'p.id', '=', 'wp.product_id')
            ->where('wp.warehouse_id', $this->wh->id);

        // 🔗 انضمام التصنيفات حسب المتاح
        $joinedCategories = false;
        if (Schema::hasColumn('products', 'category_id')) {
            $query->leftJoin('categories as c', 'c.id', '=', 'p.category_id');
            $joinedCategories = true;
        } elseif (Schema::hasTable('product_category')) {
            $query->leftJoin('product_category as pc', 'pc.product_id', '=', 'p.id')
                  ->leftJoin('categories as c', 'c.id', '=', 'pc.category_id');
            $joinedCategories = true;
        } elseif (Schema::hasTable('category_product')) {
            $query->leftJoin('category_product as cp', 'cp.product_id', '=', 'p.id')
                  ->leftJoin('categories as c', 'c.id', '=', 'cp.category_id');
            $joinedCategories = true;
        }

        $select = $columns;
        // اسم المنتج
        $select[] = DB::raw("$productNameExpr AS product_name");

        // اسم التصنيف (فقط لو عملنا join فعلاً)
        if ($joinedCategories) {
            $categoryNameExpr = $this->flexNameExpr('c.', 'categories');
            $select[] = DB::raw("$categoryNameExpr AS category_name");
        } else {
            $select[] = DB::raw("NULL AS category_name");
        }

        $this->products = $query->select($select)->get()->map(function ($r) {
            return (object)[
                'id'             => $r->id,
                'code'           => $r->code,
                'label'          => $this->label($r->product_name),
                'category_label' => $this->label($r->category_name),
                'image_path'     => property_exists($r, 'image_path') ? $r->image_path : null,
                'image_url'      => property_exists($r, 'image_url') ? $r->image_url : null,
                'unit_key'       => property_exists($r, 'unit_key') ? $r->unit_key : null,
            ];
        });

        $this->stats = [
            'categories' => $cats->count(),
            'products'   => $this->products->count(),
        ];
    }

    /** 🏷 تفكيك الاسم حسب اللغة (array/JSON/raw) */
    private function label($raw): string
    {
        if ($raw === null) return '';
        $lang = $this->lang;

        if (is_array($raw)) {
            return (string) ($raw[$lang] ?? ($raw['ar'] ?? ($raw['en'] ?? '')));
        }

        $arr = json_decode((string)$raw, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($arr)) {
            return (string) ($arr[$lang] ?? ($arr['ar'] ?? ($arr['en'] ?? '')));
        }

        return (string) $raw;
    }

    /**
     * يبني تعبير SQL مرن لاسم الجدول/الـ alias:
     * - يفضّل name_ar/name_en لو موجودين
     * - لو فيه name (JSON/نص) يقرأ منه حسب اللغة
     * - بدائل: ar_name/en_name أو title/label
     * - وإلا NULL
     */
    private function flexNameExpr(string $aliasDot, string $table): string
    {
        $prefix = rtrim($aliasDot, '.') . '.';
        $locale = $this->lang === 'en' ? 'en' : 'ar';

        // 1) name_ar/name_en
        if (Schema::hasColumn($table, 'name_ar') && Schema::hasColumn($table, 'name_en')) {
            return "CASE WHEN '{$locale}'='ar' THEN {$prefix}name_ar ELSE {$prefix}name_en END";
        }

        // 2) name (JSON أو نص)
        if (Schema::hasColumn($table, 'name')) {
            $jsonPath = '$."' . $locale . '"';
            return "IF(JSON_VALID({$prefix}name), JSON_UNQUOTE(JSON_EXTRACT({$prefix}name, '{$jsonPath}')), {$prefix}name)";
        }

        // 3) بدائل شائعة
        if ($locale === 'ar' && Schema::hasColumn($table, 'ar_name')) {
            return "{$prefix}ar_name";
        }
        if ($locale === 'en' && Schema::hasColumn($table, 'en_name')) {
            return "{$prefix}en_name";
        }
        if (Schema::hasColumn($table, 'title')) {
            return "{$prefix}title";
        }
        if (Schema::hasColumn($table, 'label')) {
            return "{$prefix}label";
        }

        // 4) لا يوجد أي عمود اسم معروف
        return "NULL";
    }

    public function render()
    {
        return view('livewire.inventory.warehouses.show', [
            'wh'             => $this->wh,
            'branchLabel'    => $this->branchLabel,
            'address'        => $this->address,
            'managers'       => $this->managers,
            'categoryLabels' => $this->categoryLabels,
            'products'       => $this->products,
            'stats'          => $this->stats,
        ]);
    }
}
