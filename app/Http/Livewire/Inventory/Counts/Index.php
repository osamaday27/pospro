<?php

namespace App\Http\Livewire\Inventory\Counts;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;
use App\models\inventory\{stock_count, warehouse};

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    /* ------------------ حقول نموذج إنشاء جرد ------------------ */
    public $warehouse_id = '';
    public $policy       = 'periodic'; // periodic | spot
    public $notes        = '';

    /* ------------------ فلاتر/بحث قائمة الجرد ------------------ */
    public $f_warehouse_id = '';
    public $f_status       = '';       // open | closed | approved | ''
    public $f_policy       = '';       // periodic | spot | ''
    public $f_date_from    = '';       // Y-m-d
    public $f_date_to      = '';       // Y-m-d
    public $search         = '';

    protected $queryString = [
        'f_warehouse_id' => ['except' => ''],
        'f_status'       => ['except' => ''],
        'f_policy'       => ['except' => ''],
        'f_date_from'    => ['except' => ''],
        'f_date_to'      => ['except' => ''],
        'search'         => ['except' => ''],
        'page'           => ['except' => 1],
    ];

    /* ------------------ القواعد والرسائل ------------------ */
    protected function rules()
    {
        return [
            'warehouse_id' => ['required', Rule::exists((new warehouse)->getTable(),'id')],
            'policy'       => ['required', Rule::in(['periodic','spot'])],
            'notes'        => ['nullable','string','max:2000'],
        ];
    }

    protected $messages = [
        'warehouse_id.required' => 'اختَر المخزن',
        'warehouse_id.exists'   => 'المخزن غير موجود',
        'policy.required'       => 'اختَر نوع الجرد',
        'policy.in'             => 'نوع الجرد غير صحيح',
        'notes.max'             => 'الحد الأقصى للملاحظات 2000 حرف',
    ];

    /* إعادة ضبط الصفحة عند تغيير أي فلتر */
    public function updating($name, $value)
    {
        if (in_array($name, ['f_warehouse_id','f_status','f_policy','f_date_from','f_date_to','search'])) {
            $this->resetPage();
        }
    }

    /* ------------------ إنشاء جرد جديد ------------------ */
    public function startCount()
    {
        $data = $this->validate();

        // منع تكرار جرد مفتوح لنفس المخزن
        $openExists = stock_count::where('warehouse_id', $data['warehouse_id'])
            ->where('status', 'open')
            ->exists();

        if ($openExists) {
            session()->flash('error', 'يوجد جرد مفتوح لهذا المخزن بالفعل. يُرجى إغلاقه أو اعتماده أولاً.');
            return;
        }

        stock_count::create([
            'warehouse_id' => $data['warehouse_id'],
            'policy'       => $data['policy'],
            'started_at'   => now(),
            'status'       => 'open',
            'notes'        => $data['notes'] ?: null,
        ]);

        session()->flash('success', trans('pos.saved_success', [], app()->getLocale()) ?: 'تم إنشاء الجرد بنجاح');
        $this->reset(['warehouse_id','policy','notes']);
        $this->policy = 'periodic';
        $this->resetPage();
    }

    /* إغلاق الجرد (بدون اعتماد) */
    public function close($id)
    {
        $row = stock_count::find($id);
        if (!$row) { session()->flash('error','السجل غير موجود'); return; }
        if ($row->status !== 'open') { session()->flash('error','لا يمكن إغلاق جرد غير مفتوح'); return; }

        $row->update(['status' => 'closed']);
        session()->flash('success','تم إغلاق الجرد.');
    }

    /* اعتماد الجرد (mark approved + timestamp) */
    public function approve($id)
    {
        abort_unless(auth()->user()?->can('inventory.transactions.manage'), 403);
        $row = stock_count::find($id);
        if (!$row) { session()->flash('error','السجل غير موجود'); return; }
        if (!in_array($row->status, ['open','closed'])) {
            session()->flash('error','لا يمكن اعتماد هذا السجل');
            return;
        }

        $row->update([
            'status'      => 'approved',
            'approved_at' => now(),
        ]);

        session()->flash('success','تم اعتماد الجرد.');
    }

    /* حذف (للجرد غير المعتمد فقط) */
    public function delete($id)
    {
        abort_unless(auth()->user()?->can('inventory.transactions.manage'), 403);
        $row = stock_count::find($id);
        if (!$row) { session()->flash('error','السجل غير موجود'); return; }
        if ($row->status === 'approved') {
            session()->flash('error','لا يمكن حذف جرد معتمد');
            return;
        }
        $row->delete();
        session()->flash('success','تم حذف الجرد.');
        $this->resetPage();
    }

    /* ------------------ الاستعلام الأساسي للقائمة ------------------ */
    private function baseQuery()
    {
        $q = stock_count::query()
            ->with(['warehouse:id,name'])
            ->orderByDesc('id');

        // فلاتر
        $q->when($this->f_warehouse_id !== '', fn($x)=>$x->where('warehouse_id', $this->f_warehouse_id));
        $q->when($this->f_status !== '',       fn($x)=>$x->where('status',       $this->f_status));
        $q->when($this->f_policy !== '',       fn($x)=>$x->where('policy',       $this->f_policy));

        if ($this->f_date_from !== '') {
            $from = Carbon::parse($this->f_date_from)->startOfDay();
            $q->where('started_at', '>=', $from);
        }
        if ($this->f_date_to !== '') {
            $to = Carbon::parse($this->f_date_to)->endOfDay();
            $q->where('started_at', '<=', $to);
        }

        if ($this->search !== '') {
            $s = '%'.$this->search.'%';
            $q->where(function($w) use ($s){
                $w->whereHas('warehouse', fn($wh)=>$wh->where('name','like',$s))
                  ->orWhere('notes','like',$s)
                  ->orWhere('id','like',$s);
            });
        }

        return $q;
    }

    public function render()
    {
        $counts     = $this->baseQuery()->paginate(10);
        $warehouses = warehouse::orderBy('name')->get(['id','name']);

        // KPIs بسيطة للواجهة (لو بتحب تعرضها)
        $kpis = [
            'open'     => (clone $this->baseQuery())->where('status','open')->count(),
            'closed'   => (clone $this->baseQuery())->where('status','closed')->count(),
            'approved' => (clone $this->baseQuery())->where('status','approved')->count(),
            'total'    => (clone $this->baseQuery())->count(),
        ];

        return view('livewire.inventory.counts.index', compact('counts','warehouses','kpis'));
    }
}
