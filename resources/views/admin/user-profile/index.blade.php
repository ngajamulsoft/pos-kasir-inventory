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
            <h2 class="page-heading">User Profile</h2>
            <a href="{{ route('user.profile.edit') }}" class="btn btn-success">Edit Profile</a>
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
                    <div class="media align-items-center mb-4">
                        <img
                        class="mr-3 rounded-circle mr-0 mr-sm-3"
                        src="{{ $profile?->image
                                ? asset($profile->image)
                                : 'https://placehold.co/200x200' }}"
                        width="80"
                        height="80"
                        alt="">
                        <div class="media-body">
                            <h3 class="mb-0">{{ $user->name }}</h3>
                            <p class="text-muted mb-0">{{ $user->roles()->pluck('display_name')->first() }}</p>
                        </div>
                    </div>

                    <h4>Address</h4>
                    <p class="text-muted">{{ $profile?->address ? $profile->address : 'Alamat belum diisi' }}</p>
                    <ul class="card-profile__info">
                        <li class="mb-1"><strong class="text-dark mr-4">Mobile</strong> <span>{{ $profile?->phone ? $profile->phone : '-' }}</span></li>
                        <li><strong class="text-dark mr-4">Email</strong> <span>{{ $user->email }}</span></li>
                    </ul>
                                
                </div>

            </div>
        </div>
    </div>
</div>
@endsection