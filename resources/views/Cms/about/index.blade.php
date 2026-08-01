@extends('layouts.app')
@section('title', 'Content Management')
@section('page-title', 'About')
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
                    <h5 class="card-title">About</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-responsive-sm">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ( $sliders as $slider )
                                    
                                <tr>
                                    <td>
                                        <img src="{{ $slider->image ? asset($slider->image) : 'https://placehold.co/200x200' }}" class="img-thumbnail rounded" alt="" style="width: 200px; height: 200px;">
                                    </td>                                    
                                    <td>{{ $slider->title }}</td>
                                    <td>{{ $slider->description }}</td>                                    
                                    <td>
                                        <div class="d-flex  gap-2 align-items-center">
                                            <a href="{{ route('cms.about.slider.edit',$slider->id) }}" class="btn btn-success">Edit</a>
                                            
                                        </div>
                                    </td>
                                </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                    <h5>{{ $about->title }}</h5>
                    <p>{{ $about->description }}</p>
                    <a href="{{ route('cms.about.edit',$about->id) }}" class="btn btn-primary">Edit About</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection