@extends('layouts.app')
@section('title', 'Content Management')
@section('page-title', 'Image Slider')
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
                    <h5 class="card-title">Edit Image Slider</h5>
                    <form action="{{ route('cms.about.slider.update',$slider->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="form-group">
                            <label for="name">Title</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ $slider->title }}" placeholder="Enter title">
                            @error('title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="name">Description</label>
                            <input type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description" value="{{ $slider->description }}" placeholder="Enter description">
                            @error('description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="name">Image Upload</label>
                            <input type="file" 
                                    name="image"
                                    id="image"
                                    accept="image/*"
                                    class="form-control mb-3">
                                @error('image')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                                
                                <img id="preview-image" src="{{ $slider?->image
                                        ? asset( $slider->image)
                                        : 'https://placehold.co/200x200' }}"
                                class="img-thumbnail rounded"
                                width="200">
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                        
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('image').addEventListener('change', function() {

    const file = this.files[0];

    if (!file) return;

    if (!file.type.startsWith('image/')) {
        alert('File harus berupa gambar.');
        this.value = '';
        return;
    }

    document.getElementById('preview-image').src =
        URL.createObjectURL(file);
});
</script>
@endsection