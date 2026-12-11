@extends('layouts.app') 
  
@section('content') 
<div class="container-fluid py-3"> 
    <h3>User Details</h3> 
    <div class="card card-info card-outline"> 
        <div class="card-body"> 
            <dl class="row mb-0"> 
                <dt class="col-sm-3">Name</dt> 
                <dd class="col-sm-9">{{ $user->name }}</dd> 
                <dt class="col-sm-3">Email</dt> 
                <dd class="col-sm-9">{{ $user->email }}</dd> 
                <dt class="col-sm-3">Created At</dt> 
                <dd class="col-sm-9"> 
                    {{ $user->created_at->format('M d, Y h:i A') }} 
                </dd> 
            </dl> 
        </div> 
        <div class="card-footer"> 
            <a href="{{ route('users.edit', $user) }}" 
                class="btn btn-warning">Edit User</a> 
            <a href="{{ route('users.index') }}" 
                class="btn btn-secondary">Back to List</a> 
        </div> 
    </div> 
</div> 
@endsection 