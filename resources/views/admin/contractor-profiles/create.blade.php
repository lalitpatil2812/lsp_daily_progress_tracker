@extends('layouts.adminlte')
@section('title','Create Contractor Profiles')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Contractor Profiles</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('contractor-profiles.store') }">@csrf @include('admin.contractor-profiles.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('contractor-profiles.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
