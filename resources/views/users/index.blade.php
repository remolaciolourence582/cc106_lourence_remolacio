@extends('layouts.app') 
  
@section('content') 
<div class="container-fluid py-3"> 
    <div class="d-flex justify-content-between align-items-center mb-3"> 
        <h3 class="mb-0">User Management</h3> 
        <a href="{{ route('users.create') }}" class="btn btn-primary"> 
            Add New User 
        </a> 
    </div> 
  
    @if (session('success')) 
        <div class="alert alert-success">{{ session('success') }}</div> 
    @endif 
  
    <div class="card card-primary card-outline"> 
        <div class="card-header"><h5 class="card-title mb-0">Users List</h5></div> 
        <div class="card-body"> 
            <div class="table-responsive"> 
                <table class="table table-bordered table-striped"> 
                    <thead> 
                        <tr> 
                            <th>Name</th> 
                            <th>Email</th> 
                            <th>Created At</th> 
                            <th>Actions</th> 
                        </tr> 
                    </thead> 
                    <tbody> 
                        @forelse ($users as $user) 
                            <tr> 
                                <td>{{ $user->name }}</td> 
                                <td>{{ $user->email }}</td> 
                                <td>{{ $user->created_at }}</td> 
                                <td> 
                                    <a href="{{ route('users.show', $user) }}" 
                                        class="btn btn-info btn-sm">View</a> 
                                    <a href="{{ route('users.edit', $user) }}" 
                                        class="btn btn-warning btn-sm">Edit</a> 
                                    <form action="{{ route('users.destroy', $user) }}" 
                                        method="POST" class="d-inline" 
                                        onsubmit="return confirm('Delete this user?');"> 
                                        @csrf 
                                        @method('DELETE') 
                                        <button type="submit" 
                                            class="btn btn-danger btn-sm">Delete</button> 
                                    </form> 
                                </td> 
                            </tr> 
                        @empty 
                            <tr><td colspan="4" class="text-center"> 
                                No users found. 
                            </td></tr> 
                        @endforelse 
                    </tbody> 
                </table> 
            </div> 
        </div> 
    </div> 
</div> 
@endsection