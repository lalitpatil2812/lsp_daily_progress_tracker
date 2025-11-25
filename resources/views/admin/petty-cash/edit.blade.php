@extends('layouts.adminlte')
@section('title','Edit Petty Cash')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Petty Cash</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('petty-cash.update',$item) }">@csrf @method('PUT')@include('admin.petty-cash.form')<div class="mt-3"><button class="btn btn-success">Update</button><a
                class="btn btn-secondary" href="{ route('petty-cash.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
