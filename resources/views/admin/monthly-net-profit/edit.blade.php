@extends('layouts.adminlte')
@section('title','Edit Monthly Net Profit')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Monthly Net Profit</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('monthly-net-profit.update',$item) }">@csrf @method('PUT')@include('admin.monthly-net-profit.form')<div class="mt-3"><button
                class="btn btn-success">Update</button><a class="btn btn-secondary" href="{ route('monthly-net-profit.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
