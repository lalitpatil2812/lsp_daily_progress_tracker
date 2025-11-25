@extends('layouts.adminlte')
@section('title','Create Contractor Bank Details')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Contractor Bank Details</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('contractor-bank-details.store') }">@csrf @include('admin.contractor-bank-details.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('contractor-bank-details.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
