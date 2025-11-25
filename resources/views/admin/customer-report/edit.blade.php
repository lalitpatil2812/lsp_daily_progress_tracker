@extends('layouts.adminlte')
@section('title','Edit Customer Report')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Customer Report</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('customer-report.update',$item) }">@csrf @method('PUT')@include('admin.customer-report.form')<div class="mt-3"><button
                class="btn btn-success">Update</button><a class="btn btn-secondary" href="{ route('customer-report.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
