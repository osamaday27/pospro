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

    public function mount(Warehouse $warehouse): void
    {
        $this->wh = $warehouse->loadMissing('branch');
        $this->branchLabel = $this->label(optional($this->wh->branch)->name);

        // 🗺 العنوان
        $this->address['country']     = optional(DB::table('country')->where('id', $this->wh->country_id)->first())->name;
        $this->address['governorate'] = optional(DB::table('governorate')->where('id', $this->wh->governorate_id)->first())->name;
        $this->address['city']        = optional(DB::table('city')->where('id', $this->wh->city_id)->first())->name;
        $this->address['area']        = optional(DB::table('area')->where('id', $this->wh->area_id)->first())->name;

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

        // 🧩 الأقسام
        $cats = DB::table('warehouse_category as wc')
            ->join('categories as c', 'c.id', '=', 'wc.category_id')
            ->where('wc.warehouse_id', $this->wh->id)
            ->select('c.id', 'c.name')
            ->get();

        $this->categoryLabels = $cats
            ->map(fn($r) => $this->label($r->name))
            ->filter()
            ->values()
            ->all();

        // 📦 المنتجات
        $columns = ['p.id', 'p.code', 'p.name as product_name', 'c.name as category_name'];

        // تحقق من الأعمدة الاختيارية قبل إضافتها
        if (Schema::hasColumn('products', 'image_path')) $columns[] = 'p.image_path';
        if (Schema::hasColumn('products', 'image_url'))  $columns[] = 'p.image_url';
        if (Schema::hasColumn('products', 'unit_key'))   $columns[] = 'p.unit_key';

        $this->products = DB::table('warehouse_product as wp')
            ->join('products as p', 'p.id', '=', 'wp.product_id')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->where('wp.warehouse_id', $this->wh->id)
            ->select($columns)
            ->get()
            ->map(function ($r) {
                return (object)[
                    'id'             => $r->id,
                    'code'            => $r->code,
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

    /** 🏷 ترجمة الأسماء حسب اللغة */
    private function label($raw): string
    {
        $lang = app()->getLocale() ?: 'ar';
        if (is_array($raw)) {
            $arr = $raw;
        } else {
            $arr = json_decode((string)$raw, true);
        }
        if (is_array($arr)) {
            return (string)($arr[$lang] ?? ($arr['ar'] ?? ($arr['en'] ?? '')));
        }
        return (string)$raw;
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
