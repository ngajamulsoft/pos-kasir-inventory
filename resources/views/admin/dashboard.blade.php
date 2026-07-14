@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard Admin')
@section('content')
    <div class="row">
        <h1>Welcome to the {{ Auth::user()->roles[0]->display_name }} Dashboard</h1>
    </div>
@endsection