@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'User Profile')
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
            <h2 class="page-heading">Edit Profile</h2>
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
                    <form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
                        @csrf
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
                                        value="{{ $user->name }}" 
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
                                    <label>Email *</label>
                                    <input type="email"
                                        name="email" 
                                        class="form-control text-muted 
                                        @error('email')
                                            is-invalid
                                        @enderror" 
                                         
                                        value="{{ $user->email }}" 
                                        required readonly>
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                </div>
                            </div>    
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Address</label>
                                    <input type="text"
                                        name="address" 
                                        class="form-control 
                                        @error('address')
                                            is-invalid
                                        @enderror" 
                                        placeholder="Enter Address" 
                                        value="{{ $profile?->address }}" 
                                    >
                                    @error('address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input type="number"
                                        name="phone" 
                                        class="form-control 
                                        @error('phone')
                                            is-invalid
                                        @enderror" 
                                        placeholder="Enter Phone" 
                                        value="{{ $profile?->phone }}" 
                                    >
                                    @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <input type="file" 
                                    name="image"
                                    id="image"
                                    accept="image/*"
                                    class="form-control mb-3">
                                @error('image')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                                
                                <img id="preview-image" src="{{ $profile?->image
                                        ? asset( $profile->image)
                                        : 'https://placehold.co/200x200' }}"
                                class="img-thumbnail rounded"
                                width="200">
                        </div>


                        </div>
                        <button type="submit" class="btn btn-danger">Update</button>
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
