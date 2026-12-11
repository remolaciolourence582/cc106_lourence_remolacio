@extends('layouts.app') 
  
@section('content') 
 
<div class="container-fluid py-3"> 
    <h3>Create User</h3> 
    <div class="card card-primary card-outline"> 
        <div class="card-body"> 
            <form action="{{ route('users.store') }}" method="POST"> 
                @csrf 
                <div class="form-group mb-3"> 
                    <label for="name">Name</label> 
                    <input type="text" id="name" name="name" 
                        class="form-control" value="{{ old('name') }}" required> 
                    @error('name') 
                        <small class="text-danger">{{ $message }}</small> 
                    @enderror 
                </div> 
                <div class="form-group mb-3"> 
                    <label for="email">Email</label> 
                    <input type="email" id="email" name="email" 
                        class="form-control" value="{{ old('email') }}" required> 
                    @error('email') 
                        <small class="text-danger">{{ $message }}</small> 
                    @enderror 
                </div> 
                <div class="form-group mb-3"> 
                    <label for="password">Password</label> 
                    <input type="password" id="password" name="password" 
                        class="form-control" required> 
                    @error('password') 
                        <small class="text-danger">{{ $message }}</small> 
                    @enderror 
                </div> 
                <div class="form-group mb-3"> 
                    <label for="password_confirmation">Confirm Password</label> 
                    <input type="password" id="password_confirmation" 
                        name="password_confirmation" class="form-control" required> 
                </div> 
                <button type="submit" class="btn btn-primary">Save User</button> 
                <a href="{{ route('users.index') }}" 
                    class="btn btn-secondary">Cancel</a> 
            </form> 
        </div> 
    </div> 
</div> 
@endsection