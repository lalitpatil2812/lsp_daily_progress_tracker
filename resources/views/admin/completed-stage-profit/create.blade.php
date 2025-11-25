@extends('layouts.adminlte')
@section('title','Create Completed Stage Profit')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Completed Stage Profit</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('completed-stage-profit.store') }">@csrf @include('admin.completed-stage-profit.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('completed-stage-profit.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
