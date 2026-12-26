<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin | Sektoral</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{ url('public/backend') }}/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="{{ url('public/backend') }}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="{{ url('public/backend') }}/dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="{{ url('/') }}" class="h3"><b>Sektoral</b> Admin</a>
      <p class="text-muted mb-0 text-sm">Portal Analisis Satu Data Kab. Ketapang</p>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Silakan login untuk mengelola data &amp; analisis</p>

      @if ($errors->any())
        <div class="alert alert-danger py-2">
          {{ $errors->first() }}
        </div>
      @endif

      <form action="{{ route('backend.login.submit') }}" method="POST">
        @csrf
        <div class="input-group mb-3">
          <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Email" required autofocus>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-envelope"></span></div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
              <label for="remember">Ingat saya</label>
            </div>
          </div>
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Login</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<script src="{{ url('public/backend') }}/plugins/jquery/jquery.min.js"></script>
<script src="{{ url('public/backend') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="{{ url('public/backend') }}/dist/js/adminlte.min.js"></script>
</body>
</html>
