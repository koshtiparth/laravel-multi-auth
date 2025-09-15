@extends('layouts.admin')
@section('page-title','Customer Register')
@section('content')
<div class="card">
  <div class="card-body">
    <form id="customer-register-form" method="POST" action="{{ route('register.customer.post') }}">
      @csrf
      <div class="form-group">
        <label>First Name <span class="text-danger">*</span></label>
        <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}">
        @error('first_name') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group">
        <label>Last Name <span class="text-danger">*</span></label>
        <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}">
        @error('last_name') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group">
        <label>Email <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group">
        <label>Password <span class="text-danger">*</span></label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group">
        <label>Confirm Password <span class="text-danger">*</span></label>
        <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror">
        @error('password_confirmation') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <button class="btn btn-success" type="submit">Register as Customer</button>
    </form>
  </div>
</div>
@endsection
