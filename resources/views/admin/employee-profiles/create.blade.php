@extends('layouts.adminlte')
@section('title','Create Employee Profiles')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Employee Profiles</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('employee-profiles.store') }">@csrf @include('admin.employee-profiles.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('employee-profiles.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
