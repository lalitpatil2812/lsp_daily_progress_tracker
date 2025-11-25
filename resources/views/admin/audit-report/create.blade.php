@extends('layouts.adminlte')
@section('title','Create Audit Report')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Audit Report</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('audit-report.store') }">@csrf @include('admin.audit-report.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('audit-report.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
