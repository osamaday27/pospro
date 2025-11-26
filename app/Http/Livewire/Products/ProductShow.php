<?php

namespace App\Http\Livewire\Products;

use App\models\inventory\productstorebalance as ProductStoreBalance;
use App\models\product\product as Product;
use App\models\product\productunit as ProductUnit;
use Livewire\Component;

class ProductShow extends Component
{
    public $productId;

    public $product;

    /** @var \Illuminate\Support\Collection */
    public $units;

    /** @var \Illuminate\Support\Collection */
    public $balances;

    public $totals = [
        'quantity' => 0,
        'reserved' => 0,
        'available' => 0,
        'avg_cost' => 0,
    ];

    public function mount($productId)
    {
        $this->productId = $productId;
        $this->loadData();
    }

    public function loadData()
    {
        // المنتج + العلاقات الأساسية
        $this->product = Product::with([
            'department',
            'category',
            'supplier',
            'user',
        ])->findOrFail($this->productId);

        // وحدات المنتج من جدول product_units
        $this->units = ProductUnit::with('unit')
            ->where('product_id', $this->product->id)
            ->orderByRaw("FIELD(level,'small','medium','large')")
            ->get();

       $this->balances = productstorebalance::query()
    ->with(['store', 'baseUnit'])   // ✅ شيل :id,name_ar,name_en
    ->where('product_id', $this->product->id)
    ->where('status', 'active')
    ->orderBy('store_id')
    ->orderBy('expiry_date')
    ->get();


        $this->totals = [
            'quantity' => (float) $this->balances->sum('quantity'),
            'reserved' => (float) $this->balances->sum('reserved_quantity'),
            'available' => (float) $this->balances->sum(function ($row) {
                return (float) $row->quantity - (float) $row->reserved_quantity;
            }),
            'avg_cost' => (float) $this->balances->avg('average_cost'),
        ];
    }

    public function render()
    {
        return view('livewire.products.product-show');
    }
}
