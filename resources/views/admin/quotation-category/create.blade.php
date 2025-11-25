@extends('layouts.adminlte')
@section('title','Create Quotation Category')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Quotation Category</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('quotation-category.store') }">@csrf @include('admin.quotation-category.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('quotation-category.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
