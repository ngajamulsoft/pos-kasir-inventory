@extends('layouts.app')
@section('title', 'Categories')
@section('page-title', 'Categories')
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
<div class="container-fluid">
    <div class="row justify-content-between mb-3">
        <div class="col-12 d-flex flex-column flex-md-row align-items-center justify-content-between">
            <h2 class="page-heading">Category Management</h2>
            <a href="{{ route('products.categories.index') }}" class="btn btn-primary">Category List</a>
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
                    <h5 class="card-title">Edit Category</h5>
                    <form action="{{ route('products.categories.update',$category->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $category->name) }}" placeholder="Enter category name">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                        
                </div>
            </div>
        </div>
    </div>
</div>
@endsection