@extends('layouts.admin')

@section('page-title','User Dashboard')

@section('content')
<div class="card">
  <div class="card-body">
    <h3>Welcome, {{ auth()->user()->first_name }}!</h3>
    <p>You are logged in as <strong>{{ auth()->user()->role }}</strong>.</p>
  </div>
</div>
@endsection
