<?php

namespace App\Livewire\Admin\Permission;

use App\Models\Permission;
use Livewire\Component;
use Illuminate\Support\Str;

class Create extends Component
{
    public $name;
    public $display_name;
    public $description;
    public function render()
    {
        return view('livewire.admin.permission.create');
    }

    public function store(){
        $this->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);
        $name = Str::of($this->name)
            ->trim()
            ->replaceMatches('/\s+/', '.')
            ->replaceMatches('/\.+/', '.')
            ->trim('.');
        Permission::create([
            'name' => (string) $name,
            'display_name' => $this->display_name,
            'description' => $this->description,
        ]);

        $this->dispatch('permissionCreated');
    }
}
