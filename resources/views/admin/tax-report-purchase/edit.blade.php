@extends('layouts.adminlte')
@section('title','Edit Tax Report Purchase')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Tax Report Purchase</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('tax-report-purchase.update',$item) }">@csrf @method('PUT')@include('admin.tax-report-purchase.form')<div class="mt-3"><button
                class="btn btn-success">Update</button><a class="btn btn-secondary" href="{ route('tax-report-purchase.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
