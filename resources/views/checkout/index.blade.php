@extends('layouts.app')
@section('title', 'Checkout')
@section('page-title', 'Transaksi')
@section('content')
    <main class="row">
        <div class="topbar d-flex align-items-center justify-content-between mb-3">
            <a href="{{ route('pos.transaksi.index') }}" class="d-flex align-items-center justify-content-center btn btn-success">
                <i class="fa fa-arrow-left me-2"></i>
                Back
            </a>


            <div class="d-flex align-items-center gap-2">
                <livewire:pos.cart-nav />
                
            </div>
        
        </div>
        
        <div class="d-flex flex-column flex-md-row gap-3">
            <div class="col">
                <livewire:checkout.transaction-summary />
            </div>
            <div class="col">
            <livewire:checkout.nota-transaksi />
            </div>
            
            
        </div>
   </main>
@endsection