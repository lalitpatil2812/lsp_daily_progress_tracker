@extends('layouts.adminlte')
@section('title','Create Payment Pending')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Payment Pending</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('payment-pending.store') }">@csrf @include('admin.payment-pending.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('payment-pending.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
