<?php

namespace App\Http\Livewire\Inventory\Warehouses;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use App\models\inventory\warehouse as Warehouse;

class Show extends Component
{
    public Warehouse $wh;

    public array $stats = ['categories' => 0, 'products' => 0];
    public string $branchLabel = '';

    // العنوان
    public array $address = [
        'country'     => null,
        'governorate' => null,
        'city'        => null,
        'area'        => null,
    ];

    // الجداول المرتبطة للعرض
    /** @var \Illuminate\Support\Collection */
    public $managers;   // من warehouse_managers
    /** @var \Illuminate\Support\Collection */
    public $products;   // من warehouse_product
    public array $categoryLabels = [];

    /**
     * مهم: نستقبل الموديل نفسه من الكنترولر (مش id)
     * علشان يتوافق مع الراوت والبلـيد اللي هتبعته كـ :warehouse="$warehouse"
     */
    public function mount(Warehouse $warehouse): void
    {
        $this->wh = $warehouse->load('branch');

        // اسم الفرع حسب اللغة (لو name JSON)
        $this->branchLabel = $this->label($this->wh->branch?->name);

        // العنوان من الجداول: country / governorate / city / area  (مفردة)
        $this->address['country']     = optional(DB::table('country')->where('id', $this->wh->country_id)->first())->name;
        $this->address['governorate'] = optional(DB::table('governorate')->where('id', $this->wh->governorate_id)->first())->name;
        $this->address['city']        = optional(DB::table('city')->where('id', $this->wh->city_id)->first())->name;
        $this->address['area']        = optional(DB::table('area')->where('id', $this->wh->area_id)->first())->name;

        // ===== المسئولون من الجدول الصحيح warehouse_managers =====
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
            ])->get();

        // ===== الأقسام المرتبطة (warehouse_category) =====
        $cats = DB::table('warehouse_category as wc')
            ->join('categories as c', 'c.id', '=', 'wc.category_id')
            ->where('wc.warehouse_id', $this->wh->id)
            ->select('c.id', 'c.name')
            ->get();

        $this->categoryLabels = $cats->map(fn ($r) => $this->label($r->name))->values()->all();

        // ===== المنتجات المرتبطة (warehouse_product) =====
        $this->products = DB::table('warehouse_product as wp')
            ->join('products as p', 'p.id', '=', 'wp.product_id')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->where('wp.warehouse_id', $this->wh->id)
            
            ->select([
                'p.id',
                'p.sku',
                'p.name as product_name',
                'c.name as category_name',
            ])->get()
            ->map(function ($r) {
                return (object) [
                    'id'             => $r->id,
                    'sku'            => $r->sku,
                    'label'          => $this->label($r->product_name),
                    'category_label' => $this->label($r->category_name),
                ];

            });

        $this->stats = [
            'categories' => $cats->count(),
            'products'   => $this->products->count(),
        ];
    }

    /** إرجاع الاسم حسب اللغة سواء كان JSON أو نص عادي */
    private function label($raw): string
    {
        $lang = app()->getLocale() ?: 'ar';

        if (is_array($raw)) {
            $arr = $raw;
        } else {
            $arr = json_decode((string) $raw, true);
        }

        if (is_array($arr)) {
            return (string) ($arr[$lang] ?? ($arr['ar'] ?? ($arr['en'] ?? '')));
        }

        return (string) $raw;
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
