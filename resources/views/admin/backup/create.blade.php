@extends('layouts.adminlte')
@section('title','Create Backup')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Backup</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('backup.store') }">@csrf @include('admin.backup.form')<div class="mt-3"><button class="btn btn-success">Save</button><a class="btn btn-secondary"
                href="{ route('backup.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
