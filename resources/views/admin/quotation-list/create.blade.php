@extends('layouts.adminlte')
@section('title','Create Quotation List')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Quotation List</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('quotation-list.store') }">@csrf @include('admin.quotation-list.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('quotation-list.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
