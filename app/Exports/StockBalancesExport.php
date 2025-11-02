<?php

namespace App\Exports;

use App\models\inventory\stock_balance as StockBalance;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockBalancesExport implements FromQuery, WithHeadings, WithMapping, Responsable
{
    public $fileName = 'stock_balances.xlsx';
    protected array $f;

    public function __construct(array $filters = []) { $this->f = $filters; }

    public function query()
    {
        $q = StockBalance::query()->with(['warehouse','product','unit'])
             ->orderBy('warehouse_id')->orderBy('product_id')->orderBy('unit_id')->orderBy('expire_date');

        $s = isset($this->f['search']) && $this->f['search']!=='' ? '%'.$this->f['search'].'%' : null;

        return $q
            ->when(!empty($this->f['warehouse_id']), fn($x)=>$x->where('warehouse_id',$this->f['warehouse_id']))
            ->when(!empty($this->f['product_id']),   fn($x)=>$x->where('product_id',  $this->f['product_id']))
            ->when(!empty($this->f['unit_id']),      fn($x)=>$x->where('unit_id',     $this->f['unit_id']))
            ->when(!empty($this->f['batch_no']),     fn($x)=>$x->where('batch_no','like','%'.$this->f['batch_no'].'%'))
            ->when(($this->f['has_expiry']??'')==='yes', fn($x)=>$x->whereNotNull('expire_date'))
            ->when(($this->f['has_expiry']??'')==='no',  fn($x)=>$x->whereNull('expire_date'))
            ->when($s, function($x) use ($s){
                $x->where(function($w) use ($s){
                    $w->whereHas('product', fn($p)=>$p->where('name','like',$s)->orWhere('code','like',$s))
                      ->orWhereHas('warehouse', fn($wh)=>$wh->where('name','like',$s))
                      ->orWhereHas('unit', fn($u)=>$u->where('name','like',$s))
                      ->orWhere('batch_no','like',$s);
                });
            });
    }

    public function headings(): array
    {
        return ['المخزن','الصنف','code','الوحدة','الكمية','بالوحدة الأساسية','باتش','الصلاحية'];
    }

    public function map($b): array
    {
        return [
            $b->warehouse->name ?? '',
            $b->product->name ?? '',
            $b->product->code ?? '',
            $b->unit->name ?? '',
            (float)$b->quantity,
            (float)$b->quantity_in_basic_unit,
            $b->batch_no ?: '',
            optional($b->expire_date)->format('Y-m-d') ?: '',
        ];
    }
}
