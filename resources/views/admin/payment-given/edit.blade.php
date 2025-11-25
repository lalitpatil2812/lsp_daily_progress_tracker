@extends('layouts.adminlte')
@section('title','Edit Payment Given')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Payment Given</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('payment-given.update',$item) }">@csrf @method('PUT')@include('admin.payment-given.form')<div class="mt-3"><button class="btn btn-success">Update</button><a
                class="btn btn-secondary" href="{ route('payment-given.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
