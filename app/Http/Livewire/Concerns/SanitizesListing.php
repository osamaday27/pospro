<?php

namespace App\Http\Livewire\Concerns;

/**
 * يقيّد قيم الجداول القادمة من المتصفح/رابط الصفحة (perPage / اتجاه الترتيب)
 * حتى لا يطلب أحد آلاف السجلات دفعة واحدة أو يكسر الاستعلام بقيمة غير صالحة.
 *
 * يُفعَّل تلقائياً عبر Livewire trait hooks (booted / updated).
 */
trait SanitizesListing
{
    protected int $maxPerPage = 100;

    public function bootedSanitizesListing(): void
    {
        $this->sanitizeListingState();
    }

    public function updatedSanitizesListing(): void
    {
        $this->sanitizeListingState();
    }

    protected function sanitizeListingState(): void
    {
        if (property_exists($this, 'perPage')) {
            $per = (int) $this->perPage;
            $this->perPage = $per >= 1 && $per <= $this->maxPerPage ? $per : 10;
        }

        foreach (['sortDirection', 'sortDir'] as $prop) {
            if (property_exists($this, $prop)) {
                $this->{$prop} = strtolower((string) $this->{$prop}) === 'asc' ? 'asc' : 'desc';
            }
        }

        // اسم عمود الترتيب: حروف صغيرة و _ فقط (يمنع كسر الاستعلام بقيم عشوائية)
        if (property_exists($this, 'sortField') && ! preg_match('/^[a-z_]{1,40}$/', (string) $this->sortField)) {
            $this->sortField = 'id';
        }
    }
}
