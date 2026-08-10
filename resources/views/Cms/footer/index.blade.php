@extends('layouts.app')
@section('title', 'Content Management')
@section('page-title', 'Footer')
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
            <h2 class="page-heading">Content Management</h2>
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
                    <h5 class="card-title">Footer</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-responsive-sm">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Link</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                    
                                <tr>
                                    @foreach ( $footers as $footer )
                                        
                                    <td>{{ $footer->title }}</td>
                                    <td>{{ $footer->link }}</td>                                    
                                    <td>
                                        <div class="d-flex  gap-2 align-items-center">
                                            <a href="{{ route('cms.footer.edit',$footer->id) }}" class="btn btn-success">Edit</a>
                                            
                                        </div>
                                    </td>
                                </tr>
                                    @endforeach                                      

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection