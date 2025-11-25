@extends('layouts.adminlte')
@section('title','Create Supervisor Accounts')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Supervisor Accounts</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('supervisor-accounts.store') }">@csrf @include('admin.supervisor-accounts.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('supervisor-accounts.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
