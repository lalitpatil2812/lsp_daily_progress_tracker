@extends('layouts.adminlte')
@section('title','Edit Employee Salary Expense')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Employee Salary Expense</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('employee-salary-expense.update',$item) }">@csrf @method('PUT')@include('admin.employee-salary-expense.form')<div class="mt-3"><button
                class="btn btn-success">Update</button><a class="btn btn-secondary" href="{ route('employee-salary-expense.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
