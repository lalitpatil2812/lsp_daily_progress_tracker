@extends('layouts.adminlte')
@section('title','Create Site Report')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Site Report</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('site-report.store') }">@csrf @include('admin.site-report.form')<div class="mt-3"><button class="btn btn-success">Save</button><a class="btn btn-secondary"
                href="{ route('site-report.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
