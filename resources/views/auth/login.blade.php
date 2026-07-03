@extends('layouts.auth')

@section('title', 'Login')
@section('page-title', 'Sign In')
@section('content')
    <div class="text-center my-3">
        <img class="rounded-0" src="{{ asset('assets/img/logo.svg') }}" width="80" height="80" alt="">
    </div>
    <div class="card-body">
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group mb-4">
                <input type="email" name="email" class="form-control rounded-0 bg-transparent" placeholder="Email">
            </div>
            <div class="form-group mb-4">
                <input type="password" name="password" class="form-control rounded-0 bg-transparent" placeholder="Password">
            </div>
            <div class="form-group ml-3 mb-5">
                <input id="checkbox1" type="checkbox">
                <label class="label-checkbox ml-2 mb-0" for="checkbox1">Remember Password</label>
            </div>
            <button class="btn btn-primary btn-block border-0" type="submit">Login</button>
        </form>
    </div>
    <div class="card-footer text-center border-0 pt-0">
        <p class="mb-1">Don't have an account?</p>
        <h6><a href="#">Click me to create account</a></h6>
    </div>

@endsection