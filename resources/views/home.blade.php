@extends('layouts.admin')

@section('page-title','Welcome')

@section('content')
<div class="row">
  <!-- Intro Section -->
  <div class="col-md-12">
    <div class="jumbotron text-center bg-light p-5">
      <h1 class="display-4">Multi Registration Platform</h1>
      <p class="lead">A role-based project built with Laravel.</p>
      <hr class="my-4">
      <p>Admins manage the system, customers can register, and all users must verify their email.</p>
    </div>
  </div>
</div>

<div class="row">
  <!-- Feature Highlights -->
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title"><i class="fas fa-user-check text-success"></i> Email Verification</h5>
        <p class="card-text">Every account must be verified using a secure email code.</p>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title"><i class="fas fa-user-shield text-primary"></i> Role-based Access</h5>
        <p class="card-text">Only admins can log in, customers are limited to registration.</p>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title"><i class="fas fa-lock text-warning"></i> Secure Admin Login</h5>
        <p class="card-text">Verified admins can log in through the secure login system.</p>
      </div>
    </div>
  </div>
</div>
<div class="alert alert-info mt-4 text-center">
    <i class="fas fa-info-circle"></i>
    Please use the <strong>navigation menu above</strong> to register or log in.
  </div>
@endsection
