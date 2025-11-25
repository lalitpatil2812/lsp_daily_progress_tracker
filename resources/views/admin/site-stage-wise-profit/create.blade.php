@extends('layouts.adminlte')
@section('title','Create Site Stage Wise Profit')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Site Stage Wise Profit</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('site-stage-wise-profit.store') }">@csrf @include('admin.site-stage-wise-profit.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('site-stage-wise-profit.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
