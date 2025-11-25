@extends('layouts.adminlte')
@section('title','Edit Site Details')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Site Details</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('site-details.update',$item) }">@csrf @method('PUT')@include('admin.site-details.form')<div class="mt-3"><button class="btn btn-success">Update</button><a
                class="btn btn-secondary" href="{ route('site-details.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
