<?php

namespace App\Http\Livewire\Inventory\Warehouses;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;

use App\models\inventory\warehouse as Warehouse;
use App\models\general\branch as Branch;
use App\User;

class Create extends Component
{
    // حقول النموذج
    public $name = ['ar' => '', 'en' => ''];
    public $code;
    public $branch_id;
    public $status = 'active';
    public $warehouse_type = 'main';
    public $manager_ids = [];
    public $address = '';

    public $category_ids = [];   // ids أو ['__ALL__']
    public $product_ids  = [];   // ids أو ['__ALL__']

    // القوائم
    public $branches = [];
    public $users    = [];
    public $categories = [];
    public $products   = [];

    protected string $lang = 'ar';

    protected $rules = [
        'name.ar'           => ['required','string','max:255'],
        'name.en'           => ['required','string','max:255'],
        'code'              => ['required','string','max:50','unique:warehouses,code'],
        'branch_id'         => ['nullable','integer','exists:branches,id'],
        'status'            => ['required','in:active,inactive'],
        'warehouse_type'    => ['required','in:main,sub'],
        'manager_ids'       => ['array'],
        'manager_ids.*'     => ['integer','exists:users,id'],
        'address'           => ['nullable','string','max:2000'],
        'category_ids'      => ['array'],
        'category_ids.*'    => ['nullable'], // نسمح بـ "__ALL__"
        'product_ids'       => ['array'],
        'product_ids.*'     => ['nullable'], // نسمح بـ "__ALL__"
    ];

    private function mapWithLabel($rows, string $lang): Collection
    {
        return collect($rows)->map(function ($row) use ($lang) {
            $name  = data_get($row, 'name');
            $label = is_array($name) ? ($name[$lang] ?? '') : (string) $name;
            $label = trim($label) !== '' ? $label : '—';
            return (object)['id'=>data_get($row,'id'),'label'=>$label];
        });
    }

    public function mount(): void
    {
        $this->lang = app()->getLocale() ?: 'ar';

        $this->branches = $this->mapWithLabel(
            Branch::query()->select('id','name')->orderByDesc('id')->get(), $this->lang
        );
        $this->users = User::query()->select('id','name')->orderBy('name')->get();

        $namePath = '$."'.$this->lang.'"';
        $this->categories = DB::table('categories')
            ->select(['id', DB::raw("IF(JSON_VALID(name), JSON_UNQUOTE(JSON_EXTRACT(name, '{$namePath}')), name) AS label")])
            ->orderByDesc('id')->get();

        $this->products = collect(); // تتحمّل بعد اختيار الأقسام
    }

    /** Livewire hook: يتنفذ تلقائيًا لما تتغير category_ids (بدون wire:change) */
    public function updatedCategoryIds($value = null): void
    {
        $ids = collect($this->category_ids ?? []);
        if ($ids->contains('__ALL__')) {
            $this->category_ids = ['__ALL__']; // قفل باقي الاختيارات
        } else {
            $this->category_ids = $ids->filter(fn($v)=>is_numeric($v))->unique()->values()->all();
        }

        $this->loadProducts();
        $this->product_ids = []; // تصفير المنتجات بعد تغيير الأقسام
    }

    /** تحميل المنتجات حسب الأقسام/أو الكل */
    protected function loadProducts(): void
    {
        $namePath = '$."'.$this->lang.'"';

        // كل الأقسام => كل المنتجات
        if (collect($this->category_ids)->contains('__ALL__')) {
            $this->products = DB::table('products as p')
                ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
                ->select([
                    'p.id',
                    DB::raw("IF(JSON_VALID(p.name), JSON_UNQUOTE(JSON_EXTRACT(p.name, '{$namePath}')), p.name) AS label"),
                    'p.sku',
                    'p.category_id',
                    DB::raw("IF(JSON_VALID(c.name), JSON_UNQUOTE(JSON_EXTRACT(c.name, '{$namePath}')), c.name) AS category_label"),
                ])->orderByDesc('p.id')->get();
            return;
        }

        $catIds = collect($this->category_ids)->filter(fn($v)=>is_numeric($v))->map(fn($v)=>(int)$v)->values()->all();
        if (empty($catIds)) { $this->products = collect(); return; }

        $this->products = DB::table('products as p')
            ->join('categories as c', 'c.id', '=', 'p.category_id')
            ->whereIn('p.category_id', $catIds)
            ->select([
                'p.id',
                DB::raw("IF(JSON_VALID(p.name), JSON_UNQUOTE(JSON_EXTRACT(p.name, '{$namePath}')), p.name) AS label"),
                'p.sku',
                'p.category_id',
                DB::raw("IF(JSON_VALID(c.name), JSON_UNQUOTE(JSON_EXTRACT(c.name, '{$namePath}')), c.name) AS category_label"),
            ])->orderByDesc('p.id')->get();
    }

    /** Livewire hook: لما تتغير product_ids */
    public function updatedProductIds($value = null): void
    {
        $ids = collect($this->product_ids ?? []);
        if ($ids->contains('__ALL__')) {
            $this->product_ids = ['__ALL__']; // قفل باقي الاختيارات
            return;
        }
        $this->product_ids = $ids->filter(fn($v)=>is_numeric($v))->unique()->values()->all();
    }

    public function save()
    {
        $this->validate();

        // تنظيف المنتجات: "__ALL__" أو ids فقط من القائمة المحملة
        $selectedProducts = collect($this->product_ids ?? []);
        if ($selectedProducts->isNotEmpty()) {
            if ($selectedProducts->contains('__ALL__')) {
                $selectedProducts = collect(['__ALL__']);
            } else {
                $valid = collect($this->products ?? [])->pluck('id')->map(fn($v)=>(string)$v)->all();
                $selectedProducts = $selectedProducts->filter(fn($id)=>in_array((string)$id, $valid))->values();
            }
        }

        // تنظيف الأقسام: "__ALL__" أو أرقام
        $selectedCategories = collect($this->category_ids ?? []);
        if ($selectedCategories->contains('__ALL__')) {
            $categoryIds = ['__ALL__'];
            $firstCat    = null; // للتوافق الخلفي
        } else {
            $categoryIds = $selectedCategories->filter(fn($v)=>is_numeric($v))->map(fn($v)=>(int)$v)->values()->all();
            $firstCat    = $categoryIds[0] ?? null;
        }

        // نبني الداتا ونراعي وجود/عدم وجود عمود category_ids
        $data = [
            'name'           => $this->name,
            'code'           => Str::upper(trim($this->code)),
            'branch_id'      => $this->branch_id ?: null,
            'status'         => $this->status,
            'warehouse_type' => $this->warehouse_type,
            'manager_ids'    => array_values($this->manager_ids ?: []),
            'address'        => (string)$this->address,
            'category_id'    => $firstCat,                 // توافق خلفي
            'product_ids'    => $selectedProducts->all(),  // JSON عبر casts
        ];

        if (Schema::hasColumn('warehouses', 'category_ids')) {
            $data['category_ids'] = $categoryIds;         // JSON عبر casts
        }

        Warehouse::create($data);

        session()->flash('success', __('pos.msg_created'));
        return redirect()->route('inventory.warehouses.index');
    }

    public function render()
    {
        return view('livewire.inventory.warehouses.create', [
            'branches'   => $this->branches,
            'users'      => $this->users,
            'categories' => $this->categories,
            'products'   => $this->products,
        ]);
    }
}
