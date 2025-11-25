@extends('layouts.adminlte')
@section('title','Create Petty Cash')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Petty Cash</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('petty-cash.store') }">@csrf @include('admin.petty-cash.form')<div class="mt-3"><button class="btn btn-success">Save</button><a class="btn btn-secondary"
                href="{ route('petty-cash.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
