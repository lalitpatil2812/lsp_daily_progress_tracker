@extends('layouts.adminlte')
@section('title','Edit Construction Information')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Construction Information</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('construction-information.update',$item) }">@csrf @method('PUT')@include('admin.construction-information.form')<div class="mt-3"><button
                class="btn btn-success">Update</button><a class="btn btn-secondary" href="{ route('construction-information.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
