@extends('layouts.adminlte')
@section('title','Create Unit Details')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Unit Details</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('unit-details.store') }">@csrf @include('admin.unit-details.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('unit-details.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
