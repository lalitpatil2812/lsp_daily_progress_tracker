@extends('layouts.adminlte')
@section('title','Create Material Register')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Material Register</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('material-register.store') }">@csrf @include('admin.material-register.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('material-register.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
