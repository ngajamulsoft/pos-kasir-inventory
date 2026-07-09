<?php

namespace App\Livewire\Admin\Permission;

use App\Models\Permission;
use Livewire\WithPagination;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\Attributes\On;
class Index extends Component
{
    use WithPagination;

    #[Url(except:'')]
    public $search = '';
    public $paginate=10;
    public $formVisible;
    public $formUpdate = false;
    public $editPermissionId;

    protected $paginationTheme = 'bootstrap';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $permissions = Permission::query()
        ->when($this->search, function ($query) {
            $query->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('display_name', 'like', '%' . $this->search . '%');
            });
        })
        ->latest()
        ->paginate($this->paginate);

        return view('livewire.admin.permission.index', [
            'permissions' => $permissions,
        ]);

    }
    #[On('formClose')]
    public function formCloseHandler(){
        $this->formVisible = false;
        $this->formUpdate = false;
    }

    public function createUserPermission(){
        $this->formUpdate = false;
        $this->formVisible = true;
    }

    #[On('permissionCreated')]
    public function permissionCreatedHandler(){
        $this->formVisible = false;
        session()->flash('message', 'Permission created successfully.');
        session()->flash('type', 'success');
    }

    public function editPermission($id){
        $this->formVisible = true;
        $this->formUpdate = true;
        $this->editPermissionId = $id;
    }

    #[On('permissionUpdated')]
    public function permissionUpdatedHandler(){
        $this->formVisible = false;
        session()->flash('message', 'Permission updated successfully.');
        session()->flash('type', 'success');
    }

    public function deletePermission($id)
    {
        $permission = Permission::find($id);

        if (!$permission) {
            return;
        }

        $permission->delete();

        session()->flash('message', 'Permission deleted successfully.');
        session()->flash('type', 'success');
    }

}
