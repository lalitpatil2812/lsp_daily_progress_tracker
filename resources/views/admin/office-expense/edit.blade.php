@extends('layouts.adminlte')
@section('title','Edit Office Expense')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Office Expense</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('office-expense.update',$item) }">@csrf @method('PUT')@include('admin.office-expense.form')<div class="mt-3"><button
                class="btn btn-success">Update</button><a class="btn btn-secondary" href="{ route('office-expense.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
