@extends('layouts.app')
@section('title', 'Variants')
@section('page-title', 'Variant')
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
            <h2 class="page-heading">Variant Management</h2>
            <a href="{{ route('products.variants.create') }}" class="btn btn-primary">Add Variant</a>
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
                    <h5 class="card-title">Variants</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-responsive-sm">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($variants as $variant) 
                                    
                                <tr>
                                    <td>{{ $variant->name }}</td>                                    
                                    <td style="width:200px;">
                                        <div class="d-flex  gap-2 align-items-center">
                                            <a href="{{ route('products.variants.edit',$variant->slug) }}" class="btn btn-success">Edit</a>
                                            <form action="{{ route('products.variants.destroy',$variant->id) }}" method="POST" class="form-delete">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger border-0 sweet-confirm">Delete</button>
                                            </form>
                                            
                                        </div>
                                    </td>
                                </tr>
                                @endforeach

                            </tbody>
                        </table>
                        {{ $variants->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection