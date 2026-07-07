<?php

namespace App\Livewire\Admin\Permission;

use App\Models\Permission;
use Livewire\WithPagination;
use Livewire\Component;
use Livewire\Attributes\Url;
class Index extends Component
{
    use WithPagination;

    #[Url(except:'')]
    public $search = '';
    public $paginate=10;
    public $formVisible;
    public $formUpdate = false;

    
    protected $listeners = [
        'formClose' => 'formCloseHandler'
    ];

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

        // $permissions = Permission::query()
        // ->when($this->search, function ($query) {
        //     $query->where('name', 'like', '%' . $this->search . '%');
        // })
        // ->latest()
        // ->get();

        // dd($this->search, $permissions->pluck('name'));

        // return view('livewire.admin.permission.index', [
        //     'permissions' => $permissions,
        // ]);
    }

    public function formCloseHandler(){
        $this->formVisible = false;
        $this->formUpdate = false;
    }

    public function createUserPermission(){
        $this->formVisible = true;
        $this->formUpdate = false;
    }


    public function editPermission($permissionId){
        $this->formVisible = true;
        $this->formUpdate = true;
        $permission = Permission::findOrFail($permissionId);
        $this->emit('editPermission', $permission);
    }

    public function confirmDelete($permissionId){
        $this->dispatchBrowserEvent('show-delete-confirmation', ['id' => $permissionId]);
    }

    public function deletePermission($permissionId){
        $permission = Permission::find($permissionId);

        if($permission){
            $permission->delete();
            session()->flash('message', 'Permission deleted successfully.');
            session()->flash('type', 'success');
        }
        
    }
}
