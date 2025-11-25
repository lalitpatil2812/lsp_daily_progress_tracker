@extends('layouts.adminlte')
@section('title','Create Purchase Entry')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Purchase Entry</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('purchase-entry.store') }">@csrf @include('admin.purchase-entry.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('purchase-entry.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
