<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'Dashboard') - MultiRegistration</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">
  <link rel="stylesheet" href="{{ asset('vendor/adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">
  @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
      <li class="nav-item d-none d-sm-inline-block"><a href="{{ url('/') }}" class="nav-link">Home</a></li>
    </ul>

    <ul class="navbar-nav ml-auto">
      @auth
        <li class="nav-item">
          <a class="nav-link" href="{{ route('logout') }}"
             onclick="event.preventDefault();document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i> Logout
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">
            @csrf
          </form>
        </li>
      @endauth
      @guest
        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('register.customer') }}">Register (Customer)</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('register.admin') }}">Register (Admin)</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('verification.notice') }}">Verify Account</a></li>
      @endguest
    </ul>
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ url('/') }}" class="brand-link">
      <img src="{{ asset('vendor/adminlte/dist/img/AdminLTELogo.png') }}" class="brand-image img-circle elevation-3" style="opacity:.8">
      <span class="brand-text font-weight-light">MultiRegistration</span>
    </a>
    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image"><img src="{{ asset('vendor/adminlte/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User"></div>
        <div class="info"><a href="#" class="d-block">{{ auth()->user()->first_name ?? 'Guest' }}</a></div>
      </div>

      <nav class="mt-2">
         <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">
            <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}"><i class="nav-icon fas fa-home"></i><p>Dashboard</p></a></li>
         </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper">
    <div class="content-header"><div class="container-fluid"><div class="row mb-2"><div class="col-sm-6"><h1 class="m-0">@yield('page-title','Dashboard')</h1></div></div></div></div>

    <section class="content">
      <div class="container-fluid">
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

        @yield('content')
      </div>
    </section>
  </div>

  <footer class="main-footer"><strong>&copy; {{ date('Y') }} MultiRegistration.</strong></footer>
</div>

<script src="{{ asset('vendor/adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>

<!-- jQuery Library (required for jQuery Validation) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- jQuery Validation Plugin -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
@stack('scripts')

<script>
$(document).ready(function () {
    // Admin Register
    $("#admin-register-form").validate({
        rules: {
            first_name: { required: true, minlength: 2 },
            last_name:  { required: true, minlength: 2 },
            email:      { required: true, email: true },
            password:   { required: true, minlength: 8 },
            password_confirmation: { equalTo: "#admin-register-form input[name='password']" }
        },
        messages: {
            first_name: "First name must be at least 2 characters.",
            last_name: "Last name must be at least 2 characters.",
            email: "Enter a valid email address.",
            password: {
                required: "Password is required.",
                minlength: "Password must be at least 8 characters long."
            },
            password_confirmation: "Passwords do not match."
        },
        errorClass: "text-danger",
        errorElement: "small",
        highlight: function (element) { $(element).addClass("is-invalid"); },
        unhighlight: function (element) { $(element).removeClass("is-invalid"); }
    });

    // Customer Register
    $("#customer-register-form").validate({
        rules: {
            first_name: { required: true, minlength: 2 },
            last_name:  { required: true, minlength: 2 },
            email:      { required: true, email: true },
            password:   { required: true, minlength: 8 },
            password_confirmation: { equalTo: "#customer-register-form input[name='password']" }
        },
        messages: {
            first_name: "First name must be at least 2 characters.",
            last_name: "Last name must be at least 2 characters.",
            email: "Enter a valid email address.",
            password: {
                required: "Password is required.",
                minlength: "Password must be at least 8 characters long."
            },
            password_confirmation: "Passwords do not match."
        },
        errorClass: "text-danger",
        errorElement: "small",
        highlight: function (element) { $(element).addClass("is-invalid"); },
        unhighlight: function (element) { $(element).removeClass("is-invalid"); }
    });

    // Login Form
    $("#login-form").validate({
        rules: {
            email: { required: true, email: true },
            password: { required: true }
        },
        messages: {
            email: "Enter a valid email.",
            password: "Password is required."
        },
        errorClass: "text-danger",
        errorElement: "small",
        highlight: function (element) { $(element).addClass("is-invalid"); },
        unhighlight: function (element) { $(element).removeClass("is-invalid"); }
    });

    // Verify Form
    $("#verify-form").validate({
        rules: {
            email: { required: true, email: true },
            code: { required: true, digits: true, minlength: 6, maxlength: 6 }
        },
        messages: {
            email: "Enter a valid email.",
            code: "Enter a valid 6-digit code."
        },
        errorClass: "text-danger",
        errorElement: "small",
        highlight: function (element) { $(element).addClass("is-invalid"); },
        unhighlight: function (element) { $(element).removeClass("is-invalid"); }
    });

    // Resend 
    $("#resend-form").validate({
        rules: {
            email: { required: true, email: true }
        },
        messages: {
            email: "Enter a valid email address."
        },
        errorClass: "text-danger",
        errorElement: "small",
        highlight: function (element) { $(element).addClass("is-invalid"); },
        unhighlight: function (element) { $(element).removeClass("is-invalid"); }
    });
});
</script>

</body>
</html>
