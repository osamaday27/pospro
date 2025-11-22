<?php

namespace App\Http\Livewire\unit;

use Livewire\Component;
use App\models\unit\unit;

class create extends Component
{
    public $name = ['ar'=>'', 'en'=>''];
    public $description = ['ar'=>'', 'en'=>''];
    public $status = 'active';

    protected $rules = [
        'name.ar' => 'required|string|max:255',
        'name.en' => 'required|string|max:255',
        'description.ar' => 'nullable|string|max:1000',
        'description.en' => 'nullable|string|max:1000',
        'status' => 'required|in:active,inactive',
    ];

    protected $messages = [
        'name.ar.required' => 'الاسم العربي حقل إلزامي.',
        'name.en.required' => 'الاسم الإنجليزي حقل إلزامي.',
        'status.required'  => 'يجب اختيار حالة الوحدة.',
    ];

    public function save()
    {
        $this->validate();

        $u = new unit();
        $u->setTranslations('name', $this->name);
        $u->setTranslations('description', $this->description);
        $u->status = $this->status;
        $u->save();

        session()->flash('success', __('pos.msg_created'));
        return redirect()->route('units.index');
    }

    public function render()
    {
        return view('livewire.unit.create');
    }
}
