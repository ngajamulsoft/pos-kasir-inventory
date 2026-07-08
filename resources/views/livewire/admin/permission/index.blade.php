<div>
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <div class="breadcrumb-range-picker">
                <span><i class="fa fa-calendar"></i></span>
                <span class="ml-1">{{ now()->format('d-m-Y') }}</span>
            </div>
        </div>
        <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Admin</a></li>
                <li class="breadcrumb-item active" aria-current="page">Permissions</li>
            </ol>
        </div>
    </div>
    <!-- row -->

    <div class="container-fluid">
        <input wire:model.live="search" id="search" type="text" class="form-control mb-3" name="search" placeholder="Search...">
        <div class="row justify-content-between mb-3">
            <div class="col-12 d-flex flex-column flex-md-row align-items-center justify-content-between">
                <h2 class="page-heading">Permission Management</h2>
                <button wire:click="createUserPermission" class="btn btn-primary">Create Permission</button>
            </div>
        </div>
        @if(session('message'))
            <div class="alert alert-{{ session('type') }} alert-dismissible fade show">
                <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span class="mdi mdi-close"></span>
                </button>
                {{ session('message') }}
            </div>
        @endif
        
        <div class="row">
            @if($formVisible)
                @if(!$formUpdate)
                    @livewire('admin.permission.create')
                @else
                    @livewire('admin.permission.update')
                @endif
            @endif
        </div>


    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Permissions List</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-responsive-sm">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Display Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($permissions as $permission) 
                                <tr>
                                    <td>{{ $permission->name }}</td>
                                    <td>{{ $permission->display_name }}</td>
                                    <td>
                                        <div class="d-flex  gap-2 align-items-center">
                                            <button wire:click="editPermission({{ $permission->id }})" class="btn btn-primary mr-2 border-0" ><i class="fa fa-edit"></i></button>
                                            {{-- <button
                                                x-data
                                                @click="
                                                    Swal.fire({
                                                        title: 'Apakah Anda yakin?',
                                                        text: 'Permission akan dihapus permanen.',
                                                        icon: 'warning',
                                                        showCancelButton: true,
                                                        confirmButtonColor: '#d33',
                                                        cancelButtonColor: '#3085d6',
                                                        confirmButtonText: 'Ya, Hapus!',
                                                        cancelButtonText: 'Batal'
                                                    }).then((result) => {
                                                        if (result.isConfirmed) {
                                                            $wire.deletePermission({{ $permission->id }});
                                                        }
                                                    })
                                                "
                                                class="btn btn-danger">
                                                <i class="fa fa-trash"></i>
                                            </button> --}}
                                            <x-delete-button
                                            action="deletePermission"
                                            :id="$permission->id" />
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">
                                        User permission tidak ditemukan
                                    </td>
                                </tr>
                                @endforelse

                            </tbody>
                        </table>
                        {{ $permissions->links() }}
                    </div>
                </div>

            </div>
        </div>
    </div>
    </div>
</div>

