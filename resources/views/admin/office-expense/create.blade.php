@extends('layouts.adminlte')
@section('title','Create Office Expense')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Office Expense</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('office-expense.store') }">@csrf @include('admin.office-expense.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('office-expense.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
