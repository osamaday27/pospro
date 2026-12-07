<?php

namespace App\Http\Livewire\Product;

use Livewire\Component;
use Livewire\WithPagination;
use App\models\product\product;
use App\models\product\category;
use App\models\unit\unit;

class Index extends Component
{
    use WithPagination;
    use \App\Http\Livewire\Concerns\SanitizesListing;
    use AppHttpivewireconcernssanitizeslisting;

    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['deleteConfirmed' => 'delete'];

    // فلاتر
    public $search = '';
    public $status = '';
    public $category_id = '';
    public $unit_id = '';

    // اختيار متعدد للطباعة
    public $selected = [];                    // ids
    public $qty = [];                         // [product_id => qty]
    public $select_all_current_page = false;  // تحديد كل عناصر الصفحة الحالية

    protected $queryString = ['page','search','status','category_id','unit_id'];

    public function updating($field)
    {
        if (in_array($field, ['search','status','category_id','unit_id'], true)) {
            $this->resetPage();
            $this->selected = [];
            $this->select_all_current_page = false;
        }
    }

    public function delete($id)
    {
        abort_unless(auth()->user()?->can('products.delete'), 403);
        $row = product::findOrFail($id);
        $row->delete();
        session()->flash('success', trans_or('pos.deleted_success', 'تم الحذف بنجاح'));
    }

    public function toggleStatus($id)
    {
        abort_unless(auth()->user()?->can('products.edit'), 403);
        $row = product::findOrFail($id);
        $row->status = $row->status === 'active' ? 'inactive' : 'active';
        $row->save();
        session()->flash('success', trans_or('pos.status_changed', 'تم تغيير الحالة'));
    }

    protected function baseQuery()
    {
        return product::query()
            ->with(['department']) // علاقة belongsTo Category باستخدام department_id
            ->when($this->search, function($q){
                $s = "%{$this->search}%";
                $q->where(function($qq) use ($s){
                    $qq->where('code','like',$s)
                       ->orWhere('barcode','like',$s)
                       ->orWhere('name_ar','like',$s)
                       ->orWhere('name_en','like',$s);
                });
            })
            ->when($this->status !== '', fn($q) => $q->where('status',$this->status))
            // الفلتر بالتصنيف على department_id
            ->when($this->category_id, fn($q) => $q->where('department_id',$this->category_id))
            // فلتر الوحدة: أي من وحدات المنتج الثلاثة
            ->when($this->unit_id, function($q){
                $uid = (int)$this->unit_id;
                $q->where(function($sub) use ($uid){
                    $sub->where('default_unit_id',  $uid)
                        ->orWhere('purchase_unit_id', $uid)
                        ->orWhere('sale_unit_id',     $uid);
                });
            })
            ->orderByDesc('id');
    }

    /** تحديد/إلغاء تحديد كل عناصر الصفحة الحالية */
    public function toggleSelectAllCurrentPage()
    {
        $this->select_all_current_page = !$this->select_all_current_page;

        $ids = $this->baseQuery()->paginate(10)->pluck('id')->map(fn($v)=>(int)$v)->all();

        if ($this->select_all_current_page) {
            $this->selected = array_values(array_unique(array_merge($this->selected, $ids)));
        } else {
            $this->selected = array_values(array_diff($this->selected, $ids));
        }
    }

    /** تحويل للطباعة عبر الراوت (كنترولر+بليد) */
    public function goPrintSelected()
    {
        $ids = array_map('intval', array_filter($this->selected));
        if (!$ids) {
            session()->flash('success', trans_or('pos.no_data', 'لا توجد بيانات محددة للطباعة'));
            return;
        }

        $locale = app()->getLocale() ?: 'ar';

        $products = product::whereIn('id', $ids)
            ->get(['id','code','barcode','name_ar','name_en','image_path'])
            ->map(function($p) use ($locale){
                $q = (int)($this->qty[$p->id] ?? 1);
                if ($q < 1) $q = 1;
                $label = $locale === 'ar'
                    ? ($p->name_ar ?: ($p->name_en ?? ''))
                    : ($p->name_en ?: ($p->name_ar ?? ''));
                return [
                    'id'      => (int)$p->id,
                    'code'     => (string)$p->code, // للإستمرار مع نفس مفتاح الواجهة
                    'barcode' => (string)($p->barcode ?? ''),
                    'label'   => (string)$label,
                    'image'   => $p->image_path ? asset(ltrim($p->image_path,'/')) : null,
                    'qty'     => $q,
                ];
            })
            ->filter(fn($x)=> !empty($x['barcode']))
            ->values()
            ->toArray();

        if (!$products) {
            session()->flash('success', trans_or('pos.no_data', 'لا توجد أكواد باركود قابلة للطباعة'));
            return;
        }

        $payload = base64_encode(json_encode(['items' => $products], JSON_UNESCAPED_UNICODE));
        return redirect()->route('product.barcodes', ['payload' => $payload]);
    }

    public function render()
    {
        $rows = $this->baseQuery()->paginate(10);

        // كمية افتراضية = 1 للسجلات الظاهرة
        foreach ($rows as $r) {
            if (!isset($this->qty[$r->id]) || (int)$this->qty[$r->id] < 1) {
                $this->qty[$r->id] = 1;
            }
        }

        return view('livewire.product.index', [
            'rows'       => $rows,
            // التصنيفات غالباً Translatable، لذا نستخدم getTranslation عند العرض في الفيو
            'categories' => category::orderBy('name->'.(app()->getLocale() ?: 'ar'))->get(['id','name']),
            'units'      => unit::orderBy('name->'.(app()->getLocale() ?: 'ar'))->get(['id','name']),
        ]);
    }
}
