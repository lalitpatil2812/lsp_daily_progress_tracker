@extends('layouts.adminlte')
@section('title','Edit Material Register')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Material Register</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('material-register.update',$item) }">@csrf @method('PUT')@include('admin.material-register.form')<div class="mt-3"><button
                class="btn btn-success">Update</button><a class="btn btn-secondary" href="{ route('material-register.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
