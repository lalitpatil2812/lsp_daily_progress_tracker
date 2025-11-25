@extends('layouts.adminlte')
@section('title','Create Yearly Net Profit')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Yearly Net Profit</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('yearly-net-profit.store') }">@csrf @include('admin.yearly-net-profit.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('yearly-net-profit.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
