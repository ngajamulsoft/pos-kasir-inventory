<?php

namespace App\Livewire\Variant;

use App\Models\Variant;
use Livewire\Component;
use Illuminate\Support\Str;

class Create extends Component
{

    public $name;

    public function render()
    {
        return view('livewire.variant.create');
    }

    public function store()
    {
        dd($this->name);
        $this->validate([
            'name' => 'required|string|max:255',
        ]);
        Variant::create([
            'name' => $this->name,
            'slug' => Str::slug($this->name),            
        ]);

        $this->name = '';
        $this->dispatch('variantCreated');
    }
    

    
}
