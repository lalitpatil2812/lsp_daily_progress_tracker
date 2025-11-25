@extends('layouts.adminlte')
@section('title','Create Transport Charge')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Transport Charge</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('transport-charge.store') }">@csrf @include('admin.transport-charge.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('transport-charge.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
