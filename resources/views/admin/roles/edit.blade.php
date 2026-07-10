
@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Role Management')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="breadcrumb-range-picker">
            <span><i class="fa fa-calendar"></i></span>
            <span class="ml-1">{{ now()->format('d-m-Y') }}</span>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)">{{ Str::headline(request()->segment(1)) }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">@yield('page-title')</li>
        </ol>
    </div>
</div>
<!-- row -->

<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12 d-flex flex-column flex-md-row align-items-center justify-content-between">
            <h2 class="page-heading">Role Management</h2>
            <a href="{{route('admin.roles.index')}}" class="btn btn-primary">Role List</a>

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
        <div class="col-xl-12">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Edit Role</h5>
                    <form method="POST" action="{{ route('admin.roles.update', $role->id) }}">
                        @csrf
                        @method('PUT')
                            <div class="row">
                                                                
                            <div class="col-md-6">                      
                                <div class="form-group">
                                    <label>Name *</label>
                                    <input type="text"
                                        name="name" 
                                        class="form-control 
                                        @error('name')
                                            is-invalid
                                        @enderror" 
                                        placeholder="Enter Name" 
                                        value="{{ $role->name }}" 
                                        required autocomplete="name" autofocus>
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>    
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Display Name *</label>
                                    <input 
                                    type="text" 
                                    name="display_name"
                                    class="form-control 
                                    @error('display_name')
                                            is-invalid
                                    @enderror"  
                                    placeholder="Enter Display Name" 
                                    value="{{ $role->display_name }}"
                                    required>
                                    @error('display_name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div> 
                        
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Description *</label>
                                    <input 
                                    type="text" 
                                    name="description"
                                    class="form-control 
                                    @error('description')
                                            is-invalid
                                    @enderror"  
                                    placeholder="Enter Description" 
                                    value="{{ $role->description }}"
                                    >
                                    @error('description')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="form-group row">
                                            <label for="permissions" class="col-md-3 col-form-label text-md-right">{{ __('Permissions') }}</label>
                                            <div class="col-md-7">
                                                @if (count($permissions))
                                                    <div class="row">
                                                        @foreach ($permissions as $permission)
                                                            <div class="col-12 col-sm-6 col-md-4 mb-2">
                                                                <div class="form-check">
                                                                    <input
                                                                        class="form-check-input"
                                                                        type="checkbox"
                                                                        id="permission-{{ $permission->id }}"
                                                                        name="permissions_id[]"
                                                                        value="{{ $permission->id }}"
                                                                        {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}
                                                                    >
                                                                    <label class="form-check-label" for="permission-{{ $permission->id }}">{{ $permission->display_name }}</label>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                                @error('permissions_id')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            
                            </div>                                
                                                    
                            <button type="submit" class="btn btn-primary mr-2">Update Role</button>
                        </form>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection

                        