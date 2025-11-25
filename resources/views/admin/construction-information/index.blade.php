@extends('layouts.adminlte')
@section('title','Construction Information')
@section('content')
@include('admin.shared.flash')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h3 class="card-title">
            <title>Construction Information</title>
        </h3><a href="{ route('construction-information.create') }" class="btn btn-primary">New</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>@foreach($items as $it)<tr>
                        <td>{ $it->id }</td>
                        <td>{ $it->name ?? '-' }</td>
                        <td>{ optional($it->created_at)->format('Y-m-d') }</td>
                        <td><a href="{ route('construction-information.edit',$it) }" class="btn btn-sm btn-info">Edit</a></td>
                    </tr>@endforeach</tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{ $items->links() }</div>
</div>
@endsection