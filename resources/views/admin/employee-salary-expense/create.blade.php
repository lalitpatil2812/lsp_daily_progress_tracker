@extends('layouts.adminlte')
@section('title','Create Employee Salary Expense')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">New Employee Salary Expense</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('employee-salary-expense.store') }">@csrf @include('admin.employee-salary-expense.form')<div class="mt-3"><button class="btn btn-success">Save</button><a
                class="btn btn-secondary" href="{ route('employee-salary-expense.index') }">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
