@extends('layouts.adminlte')
@section('title','Create Site Accounts')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Site Accounts</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('site-accounts.store') }">@csrf @include('admin.site-accounts.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('site-accounts.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
