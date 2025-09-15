@extends('layouts.admin')
@section('page-title','Login')
@section('content')
<div class="card">
  <div class="card-body">
    <form id="login-form" method="POST" action="{{ route('login.post') }}">
      @csrf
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

      <button class="btn btn-primary" type="submit">Login</button>
    </form>
  </div>
</div>
@endsection
