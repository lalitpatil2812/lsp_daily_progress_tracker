@extends('layouts.adminlte')
@section('title','Edit Quotation Category')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Quotation Category</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('quotation-category.update',$item) }">@csrf @method('PUT')@include('admin.quotation-category.form')<div class="mt-3"><button
                class="btn btn-success">Update</button><a class="btn btn-secondary" href="{ route('quotation-category.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
