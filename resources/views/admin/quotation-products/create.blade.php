@extends('layouts.adminlte')
@section('title','Create Quotation Products')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Quotation Products</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('quotation-products.store') }">@csrf @include('admin.quotation-products.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('quotation-products.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
