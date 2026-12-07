<?php

namespace App\Http\Livewire\Pos;

use Livewire\Component;
use Illuminate\Support\Str;
use App\models\pos\Pos;
use App\models\pos\PosLine;

class Show extends Component
{
    public int $posId;

    public ?Pos $pos = null;

    /** @var array<int,array> */
    public array $rows = [];

    public string $statusLabel = '';
    public string $statusClass = '';

    public string $invoiceDate = '';
    public string $invoiceTime = '';

    public function mount(int $posId): void
    {
        $this->posId = $posId;

        $this->pos = Pos::with([
            'lines.product',
            'warehouse',
            'customer',
            'user',
        ])->findOrFail($this->posId);

        $this->invoiceDate = optional($this->pos->pos_date)->format('Y-m-d') ?? $this->pos->pos_date;
        $this->invoiceTime = optional($this->pos->created_at)->format('H:i:s');

        $this->prepareStatusMeta();
        $this->buildRowsForView();
    }

    private function prepareStatusMeta(): void
    {
        $status = (string) $this->pos->status;

        switch ($status) {
            case Pos::STATUS_POSTED:
                $this->statusLabel = trans_or('pos.status_posted', 'مُرحّلة');
                $this->statusClass = 'badge bg-success-subtle text-success';
                break;

            case Pos::STATUS_APPROVED:
                $this->statusLabel = trans_or('pos.status_approved', 'معتمدة');
                $this->statusClass = 'badge bg-primary-subtle text-primary';
                break;

            case Pos::STATUS_CANCELLED:
                $this->statusLabel = trans_or('pos.status_cancelled', 'ملغاة');
                $this->statusClass = 'badge bg-danger-subtle text-danger';
                break;

            case Pos::STATUS_DRAFT:
            default:
                $this->statusLabel = trans_or('pos.status_draft', 'مسودة');
                $this->statusClass = 'badge bg-warning-subtle text-warning';
                break;
        }
    }

    /**
     * تجهيز صفوف العرض (منتجات + خدمات) في جدول واحد
     */
    private function buildRowsForView(): void
    {
        $this->rows = [];

        if (! $this->pos) {
            return;
        }

        foreach ($this->pos->lines as $line) {

            // 👈 سطر خدمة (نكتشفه من notes)
            if (Str::startsWith((string) $line->notes, 'service_id:')) {

                $serviceId = null;
                $serial    = null;
                $name      = trans_or('pos.service', 'الخدمة');

                if (preg_match('/service_id:(\d+);/u', (string) $line->notes, $m)) {
                    $serviceId = (int) $m[1];
                }
                if (preg_match('/serial:([^;]+);/u', (string) $line->notes, $m)) {
                    $serial = trim($m[1]);
                }
                if (preg_match('/name:([^;]+)$/u', (string) $line->notes, $m)) {
                    $name = trim($m[1]) ?: $name;
                }

                $qty   = (float) $line->qty;
                $price = (float) $line->unit_price;

                $this->rows[] = [
                    'type'        => 'service',
                    'name'        => $name,
                    'code'        => $serial,                 // بنعرض السيريال في عمود الكود
                    'barcode'     => null,
                    'uom'         => trans_or('pos.service_uom', 'خدمة'),
                    'qty'         => $qty,
                    'unit_price'  => $price,
                    'line_total'  => $qty * $price,
                    'serial'      => $serial,
                    'service_id'  => $serviceId,
                ];

                continue;
            }

            // 👈 سطر منتج
            $p = $line->product;
            $name = $p ? $this->productName($p) : ($line->code ?? __('pos.product'));

            $this->rows[] = [
                'type'        => 'product',
                'name'        => $name,
                'code'        => $p->code ?? $line->code ?? null,
                'barcode'     => $p->barcode ?? null,
                'uom'         => $line->uom_text ?? __('pos.unit'),
                'qty'         => (float) $line->qty,
                'unit_price'  => (float) $line->unit_price,
                'line_total'  => (float) $line->line_total,
                'serial'      => null,
                'product_id'  => $line->product_id,
            ];
        }
    }

    private function productName($product): string
    {
        $locale = app()->getLocale() ?: 'ar';

        $val = $locale === 'en'
            ? (string) ($product->name_en ?? '')
            : (string) ($product->name_ar ?? '');

        if (trim($val) === '') {
            $val = $locale === 'en'
                ? (string) ($product->name_ar ?? '')
                : (string) ($product->name_en ?? '');
        }

        if (trim($val) !== '') {
            return $val;
        }

        if (! empty($product->name)) {
            $raw = $product->name;
            if (is_string($raw) && (Str::startsWith($raw, '{') || Str::startsWith($raw, '['))) {
                $arr = json_decode($raw, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($arr)) {
                    foreach ([$locale, 'ar', 'en'] as $k) {
                        if (! empty($arr[$k])) {
                            return (string) $arr[$k];
                        }
                    }
                    foreach ($arr as $v) {
                        if (! empty($v)) {
                            return (string) $v;
                        }
                    }
                }
            }
        }

        return (string) ($product->code ?? $product->barcode ?? __('pos.product'));
    }

    public function render()
    {
        return view('livewire.pos.show');
    }
}
