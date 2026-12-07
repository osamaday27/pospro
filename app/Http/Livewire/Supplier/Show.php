<?php

namespace App\Http\Livewire\Supplier;

use Livewire\Component;
use App\models\supplier\supplier;

class Show extends Component
{
    /** @var \App\models\supplier\supplier */
    public supplier $supplier;

    /**
     * استلام المورد من الراوت + تحميل كل العلاقات المهمة
     */
    public function mount(supplier $supplier): void
    {
        // eager load كل العلاقات المهمة
        $supplier->load([
            'category',
            'paymentTerm',
            'country', 'governorate', 'city', 'area',

            'addresses.country',
            'addresses.governorate',
            'addresses.city',
            'addresses.area',

            'contacts',

            'qualityDocs.type',

            'contracts.paymentTerm',
            'contracts.products',

            'discounts',
            'blacklists',

            'evaluations.scores.criterion',

            // 👇 فواتير المشتريات الخاصة بالمورد + المخزن بتاع كل فاتورة
            'purchases.warehouse',
        ]);

        $this->supplier = $supplier;
    }

    /**
     * خاصية محسوبة: هل المورد جاهز للتوريد / الشراء
     */
    public function getReadyToBuyProperty(): bool
    {
        // احتياط لو الميثود مش موجودة في الموديل لأي سبب
        if (method_exists($this->supplier, 'isReadyToBuy')) {
            return (bool) $this->supplier->isReadyToBuy();
        }

        return false;
    }

    public function render()
    {
        return view('livewire.supplier.show', [
            'supplier' => $this->supplier,
        ]);
    }
}
