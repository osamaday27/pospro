<?php
// app/Http/Livewire/FinanceReceipts/Index.php

namespace App\Http\Livewire\FinanceReceipts;

use Livewire\Component;
use Livewire\WithPagination;
use App\models\finance\finance_receipt as Receipt;
use App\models\finance\finance_settings as Settings;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    use WithPagination;
    use \App\Http\Livewire\Concerns\SanitizesListing;
    use AppHttpivewireconcernssanitizeslisting;

    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['deleteConfirmed' => 'delete'];

    // فلاتر
    public $q = '';
    public $cashbox_id = 'all';
    public $method = 'all';    // cash|bank|pos|transfer|all
    public $status = 'all';    // draft|posted|returned|canceled|all
    public $date_from, $date_to;
    public $min_amount, $max_amount;
    public $trashed = 'active'; // active|with|only
    public $perPage = 10;

    // فرز
    public $sortField = 'receipt_date';
    public $sortDirection = 'desc';

    public function updatingQ(){ $this->resetPage(); }
    public function updated($name){
        if (in_array($name, ['cashbox_id','method','status','trashed','perPage','date_from','date_to','min_amount','max_amount'])) {
            $this->resetPage();
        }
    }

    public function setSort($field){
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function clearFilters(){
        $this->q='';
        $this->cashbox_id='all';
        $this->method='all';
        $this->status='all';
        $this->date_from=$this->date_to=null;
        $this->min_amount=$this->max_amount=null;
        $this->trashed='active';
        $this->perPage=10;
        $this->sortField='receipt_date';
        $this->sortDirection='desc';
        $this->resetPage();
    }

    public function delete($id){
        abort_unless(auth()->user()?->can('finance.receipts.manage'), 403);
        $row = Receipt::findOrFail($id);
        $row->delete();
        session()->flash('success', trans_or('pos.msg_deleted_success', 'تم الحذف.'));
        $this->resetPage();
    }

    public function restore($id){
        abort_unless(auth()->user()?->can('finance.receipts.manage'), 403);
        $row = Receipt::onlyTrashed()->findOrFail($id);
        $row->restore();
        session()->flash('success', trans_or('pos.msg_updated_success', 'تم الاستعادة.'));
    }

    public function setStatus($id, $status){
        abort_unless(auth()->user()?->can('finance.receipts.manage'), 403);
        if(!in_array($status, ['draft','posted','returned','canceled'])) return;
        $row = Receipt::withTrashed()->findOrFail($id);
        $row->status = $status;
        if ($status === 'returned' && !$row->return_amount) {
            $row->return_amount = 0; // يضبط من شاشة الإدارة
        }
        if ($status === 'canceled' && !$row->canceled_at) {
            $row->canceled_at = now();
        }
        $row->save();
        session()->flash('success', trans_or('pos.msg_status_toggled', 'تم تحديث الحالة.'));
    }

    public function getRowsProperty(){
        $q = Receipt::query()->with('cashbox');

        if($this->trashed==='with') $q->withTrashed();
        elseif($this->trashed==='only') $q->onlyTrashed();

        if (trim($this->q) !== '') {
            $s = '%'.trim($this->q).'%';
            $q->where(function($w) use ($s){
                $w->where('doc_no','like',$s)
                  ->orWhere('reference','like',$s)
                  ->orWhere('notes->ar','like',$s)
                  ->orWhere('notes->en','like',$s);
            });
        }

        if($this->cashbox_id !== 'all') $q->where('finance_settings_id', $this->cashbox_id);
        if(in_array($this->method, ['cash','bank','pos','transfer'])) $q->where('method', $this->method);
        if(in_array($this->status, ['draft','posted','returned','canceled'])) $q->where('status', $this->status);

        if($this->date_from) $q->whereDate('receipt_date','>=',$this->date_from);
        if($this->date_to)   $q->whereDate('receipt_date','<=',$this->date_to);

        if($this->min_amount !== null && $this->min_amount !== '') $q->where('amount_total','>=',$this->min_amount);
        if($this->max_amount !== null && $this->max_amount !== '') $q->where('amount_total','<=',$this->max_amount);

        $q->orderBy($this->sortField,$this->sortDirection);

        return $q->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.finance-receipts.index', [
            'rows'      => $this->rows,
            'cashboxes' => Settings::orderBy('id')->get(),
        ]);
    }
}
