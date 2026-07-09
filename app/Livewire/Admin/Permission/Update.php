<?php

namespace App\Livewire\Admin\Permission;

use App\Models\Permission;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Str;
class Update extends Component
{
    public $name;
    public $display_name;
    public $description;
    public $permissionId;
    
    public function mount($permissionId){
        $permission = Permission::findOrFail($permissionId);
        $this->name = $permission->name;
        $this->display_name = $permission->display_name;
        $this->description = $permission->description;
        $this->permissionId = $permission->id;
    }
    public function render()
    {
        return view('livewire.admin.permission.update');
    }

    public function update(){
        $this->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $this->permissionId,
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);
        $name = Str::of($this->name)
            ->trim()
            ->replaceMatches('/\s+/', '.')
            ->replaceMatches('/\.+/', '.')
            ->trim('.');
        $permission = Permission::find($this->permissionId);
        $permission->name = (string) $name;
        $permission->display_name = $this->display_name;
        $permission->description = $this->description;
        $permission->save();

        $this->dispatch('permissionUpdated');
    }
}
