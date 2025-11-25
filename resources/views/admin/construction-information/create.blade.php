@extends('layouts.adminlte')
@section('title','Create Construction Information')
@section('content')
@include('admin.shared.flash')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Construction Information</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('construction-information.store') }">@csrf @include('admin.construction-information.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('construction-information.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection