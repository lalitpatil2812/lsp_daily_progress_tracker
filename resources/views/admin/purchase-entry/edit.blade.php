@extends('layouts.adminlte')
@section('title','Edit Purchase Entry')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Purchase Entry</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('purchase-entry.update',$item) }">@csrf @method('PUT')@include('admin.purchase-entry.form')<div class="mt-3"><button
                class="btn btn-success">Update</button><a class="btn btn-secondary" href="{ route('purchase-entry.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
