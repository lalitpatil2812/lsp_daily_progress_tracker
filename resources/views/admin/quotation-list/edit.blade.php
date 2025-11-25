@extends('layouts.adminlte')
@section('title','Edit Quotation List')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Quotation List</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('quotation-list.update',$item) }">@csrf @method('PUT')@include('admin.quotation-list.form')<div class="mt-3"><button
                class="btn btn-success">Update</button><a class="btn btn-secondary" href="{ route('quotation-list.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
