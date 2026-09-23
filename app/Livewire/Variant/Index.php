<?php

namespace App\Livewire\Variant;

use App\Models\Variant;
use Livewire\Component;
use Livewire\Attributes\On;
class Index extends Component
{

    public function render()
    {
        $variants = Variant::orderBy('name')->get();
        return view('livewire.variant.index',compact('variants'));
    }

    #[On('variantCreated')]
    public function variantCreatedHandler(){
        session()->flash('message', 'Variant created successfully.');
        session()->flash('type', 'success');
    }
}
