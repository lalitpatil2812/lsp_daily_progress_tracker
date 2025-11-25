@extends('layouts.adminlte')
@section('title','Edit Contractor Profiles')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Contractor Profiles</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{ route('contractor-profiles.update',$item) }">@csrf @method('PUT')@include('admin.contractor-profiles.form')<div class="mt-3"><button
                class="btn btn-success">Update</button><a class="btn btn-secondary" href="{ route('contractor-profiles.index') }">Back</a></div>
        </form>
    </div>
</div>
@endsection
