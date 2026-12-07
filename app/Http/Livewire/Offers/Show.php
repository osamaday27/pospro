<?php

namespace App\Http\Livewire\Offers;

use Livewire\Component;
use App\models\offers\offers as Offer;

class Show extends Component
{
    public Offer $offer;

    /**
     * نستفيد من Route Model Binding:
     * Route::get('offers/{offer}', \App\Http\Livewire\Offers\Show::class)->name('offers.show');
     */
    public function mount(Offer $offer)
    {
        // تحميل العلاقات المطلوبة
        $this->offer = $offer->load(['branches', 'products', 'categories']);
    }

    /**
     * أسماء أيام الأسبوع للعرض الحالي
     */
    public function getDaysLabelsProperty(): ?string
    {
        $map = [
            1 => 'الإثنين',
            2 => 'الثلاثاء',
            3 => 'الأربعاء',
            4 => 'الخميس',
            5 => 'الجمعة',
            6 => 'السبت',
            7 => 'الأحد',
        ];

        $days = (array) ($this->offer->days_of_week ?? []);
        sort($days);

        if (!count($days)) {
            return null;
        }

        return collect($days)
            ->map(fn ($d) => $map[$d] ?? $d)
            ->implode('، ');
    }

    /**
     * نص مختصر لنوع العرض وقيمته
     */
    public function getTypeSummaryProperty(): string
    {
        $t = $this->offer->type;

        if (in_array($t, ['percentage', 'fixed'])) {
            return ($t === 'percentage'
                    ? __('pos.type_percentage')
                    : __('pos.type_fixed')
                ) . ' - ' . ($this->offer->discount_value ?? 0);
        }

        if ($t === 'bxgy') {
            return __('pos.type_bxgy') . ' (X=' . ($this->offer->x_qty ?? 0) . ', Y=' . ($this->offer->y_qty ?? 0) . ')';
        }

        if ($t === 'bundle') {
            return __('pos.type_bundle') . ' - ' . ($this->offer->bundle_price ?? 0);
        }

        return $t;
    }

    public function render()
    {
        return view('livewire.offers.show', [
            'offer'      => $this->offer,
            'branches'   => $this->offer->branches,
            'products'   => $this->offer->products,
            'categories' => $this->offer->categories,
        ]);
    }
}
