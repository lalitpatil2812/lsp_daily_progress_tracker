@extends('layouts.adminlte')
@section('title','Create Users')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Users</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('users.store') }">@csrf @include('admin.users.form')<div class="mt-3"><button class="btn btn-success">Save</button><a class="btn btn-secondary"
                href="{ route('users.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
