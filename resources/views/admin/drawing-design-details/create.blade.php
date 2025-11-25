@extends('layouts.adminlte')
@section('title','Create Drawing Design Details')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Drawing Design Details</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('drawing-design-details.store') }">@csrf @include('admin.drawing-design-details.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('drawing-design-details.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
