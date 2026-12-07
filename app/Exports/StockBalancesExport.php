<?php

namespace App\Exports;

use App\Queries\StockBalanceQuery;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/** تصدير أرصدة المخزون (يُقرأ على دفعات عبر FromQuery ⇒ لا يحمّل كل الجدول في الذاكرة) */
class StockBalancesExport implements FromQuery, WithHeadings, WithMapping
{
    public function __construct(private array $filters = [])
    {
    }

    public function query()
    {
        return StockBalanceQuery::make($this->filters);
    }

    public function headings(): array
    {
        return ['المخزن', 'الصنف', 'الكود', 'الوحدة الأساسية', 'الكمية', 'متوسط التكلفة', 'التشغيلة', 'الصلاحية'];
    }

    public function map($row): array
    {
        return [
            $this->label($row->warehouse?->name),
            $row->product?->name_ar ?: $row->product?->name_en,
            $row->product?->code,
            $this->label($row->unit?->name),
            (float) $row->quantity,
            (float) $row->average_cost,
            $row->batch_no ?: '',
            $row->expiry_date?->format('Y-m-d') ?: '',
        ];
    }

    /** الأسماء مخزنة JSON مترجم في بعض الجداول */
    private function label($value): string
    {
        if (is_array($value)) {
            return (string) ($value[app()->getLocale()] ?? $value['ar'] ?? reset($value) ?: '');
        }

        $decoded = is_string($value) ? json_decode($value, true) : null;

        return is_array($decoded) ? $this->label($decoded) : (string) $value;
    }
}
