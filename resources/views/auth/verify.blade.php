@extends('layouts.admin')
@section('page-title','Verify Email')
@section('content')
<div class="card">
  <div class="card-body">
    <p>Please enter your verification code (sent to your email).</p>
    <form id="verify-form" method="POST" action="{{ route('verification.verify') }}">
      @csrf
      <div class="form-group">
        <label>Email <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group">
        <label>Code <span class="text-danger">*</span></label>
        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror">
        @error('code') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <button class="btn btn-primary">Verify</button>
    </form>

    <hr>
    <form id="resend-form" method="POST" action="{{ route('verification.resend') }}">
      @csrf
      <div class="form-group">
        <label>Resend code to Email <span class="text-danger">*</span></label>
        <input type="email" name="resend_email" class="form-control @error('resend_email') is-invalid @enderror" value="{{ old('resend_email') }}">
        @error('resend_email') <small class="text-danger">{{ $message }}</small> @enderror
      </div>
      <button class="btn btn-secondary">Resend Code</button>
    </form>
  </div>
</div>
@endsection
