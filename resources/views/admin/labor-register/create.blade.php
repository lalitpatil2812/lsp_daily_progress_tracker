@extends('layouts.adminlte')
@section('title','Create Labor Register')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Labor Register</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('labor-register.store') }">@csrf @include('admin.labor-register.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('labor-register.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
