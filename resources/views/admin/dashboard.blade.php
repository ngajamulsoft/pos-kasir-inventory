@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard Admin')
@section('content')

<div class="container-fluid">
    <div class="row justify-content-between mb-3">
        <div class="col-12 d-flex flex-column flex-md-row align-items-center justify-content-between">
            <h2 class="page-heading">Welcome to the {{ Auth::user()->roles[0]->display_name }} Dashboard</h2>
        </div>
    </div>
    @if(session('message'))
        <div class="alert alert-{{ session('type','danger') }} alert-dismissible fade show">
            <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span class="mdi mdi-close"></span>
            </button>
            {{ session('message') }}
        </div>
    @endif
</div>


@endsection