@extends('layouts.adminlte')
@section('title','Edit Supervisor Accounts')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Supervisor Accounts</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('supervisor-accounts.update',$item) }">@csrf @method('PUT')@include('admin.supervisor-accounts.form')<div class="mt-3"><button
                class="btn btn-success">Update</button><a class="btn btn-secondary" href="{ route('supervisor-accounts.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
