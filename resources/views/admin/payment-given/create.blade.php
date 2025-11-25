@extends('layouts.adminlte')
@section('title','Create Payment Given')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Payment Given</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('payment-given.store') }">@csrf @include('admin.payment-given.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('payment-given.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
