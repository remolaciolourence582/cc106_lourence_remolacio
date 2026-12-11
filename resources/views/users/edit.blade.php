@extends('layouts.app') 
  
@section('content') 
<div class="container-fluid py-3"> 
    <h3>Edit User</h3> 
    <div class="card card-warning card-outline"> 
        <div class="card-body"> 
            <form action="{{ route('users.update', $user) }}" method="POST"> 
                @csrf 
                @method('PUT') 
                <div class="form-group mb-3"> 
                    <label for="name">Name</label> 
                    <input type="text" id="name" name="name" 
                        class="form-control" 
                        value="{{ old('name', $user->name) }}" required> 
                    @error('name') 
                        <small class="text-danger">{{ $message }}</small> 
                    @enderror 
                </div> 
                <div class="form-group mb-3"> 
                    <label for="email">Email</label> 
                    <input type="email" id="email" name="email" 
                        class="form-control" 
                        value="{{ old('email', $user->email) }}" required> 
                    @error('email') 
                        <small class="text-danger">{{ $message }}</small> 
                    @enderror 
                </div> 
                <div class="form-group mb-3"> 
                    <label for="password">New Password (optional)</label> 
                    <input type="password" id="password" name="password" 
                        class="form-control"> 
                    @error('password') 
                        <small class="text-danger">{{ $message }}</small> 
                    @enderror 
                </div> 
                <div class="form-group mb-3"> 
                    <label for="password_confirmation">Confirm New Password</label> 
                    <input type="password" id="password_confirmation" 
                        name="password_confirmation" class="form-control"> 
                </div> 
                <button type="submit" class="btn btn-warning">Update User</button> 
                <a href="{{ route('users.index') }}" 
                    class="btn btn-secondary">Cancel</a> 
            </form> 
        </div> 
    </div> 
</div> 
@endsection