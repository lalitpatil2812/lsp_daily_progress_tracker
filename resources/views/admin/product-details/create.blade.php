@extends('layouts.adminlte')
@section('title','Create Product Details')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Product Details</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('product-details.store') }">@csrf @include('admin.product-details.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('product-details.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
