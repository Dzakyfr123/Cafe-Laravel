@extends('templates.layout')

@section('title', 'Order Page - Cafe System')

@section('content')
<div class="container-fluid">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card shadow-sm border-0" style="border-radius: 10px;">
        <div class="card-header bg-light">
          <h5 class="mb-0"><i class="fas fa-list me-2"></i>Menu Produk</h5>
        </div>
        <div class="card-body">
          @include('order.form')
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      @include('order.cart')
    </div>
  </div>
</div>
@endsection

@push('script')
  @include('order.script')
@endpush