@extends('layouts.adminlte')
@section('title','Edit Employee Bank Details')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Employee Bank Details</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('employee-bank-details.update',$item) }">@csrf @method('PUT')@include('admin.employee-bank-details.form')<div class="mt-3"><button
                class="btn btn-success">Update</button><a class="btn btn-secondary" href="{ route('employee-bank-details.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
