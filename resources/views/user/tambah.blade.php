<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah User</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('dist/css/adminlte.min.css')}}">
</head>
<body class="hold-transition login-page">
  <div class="login-box">
    <div class="login-logo">
      <a href="#"><b>Central</b>Motor</a>
    </div>
    <div class="card">
      <div class="card-body login-card-body">

        @if (session('failed'))
          <div class="alert alert-danger">{{ session('failed') }}</div>
        @endif

        @if (session('success'))
          <div class="alert alert-success" role="alert">
            {{ session('success') }}
          </div>
        @endif

        <p class="login-box-msg">Buat akun baru</p>

        <form action="/register" method="post">
          @csrf

          <!-- Name Input -->
          @error('name')
            <small class="text-danger">{{ $message }}</small>
          @enderror
          <div class="input-group mb-3">
            <input type="text" name="name" class="form-control" placeholder="Name" value="{{ old('name') }}">
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>
          </div>

          <!-- Email Input -->
          @error('email')
            <small class="text-danger">{{ $message }}</small>
          @enderror
          <div class="input-group mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}">
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-envelope"></span>
              </div>
            </div>
          </div>

          <!-- Password Input -->
          @error('password')
            <small class="text-danger">{{ $message }}</small>
          @enderror
          <div class="input-group mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" id="password">
            <div class="input-group-append show-password">
              <div class="input-group-text">
                <span class="fas fa-lock" id="password-lock"></span>
              </div>
            </div>
          </div>

          <!-- Confirm Password Input -->
          @error('confirm-password')
            <small class="text-danger">{{ $message }}</small>
          @enderror
          <div class="input-group mb-3">
            <input type="password" name="confirm-password" class="form-control" placeholder="Password Confirmation" id="confirm-password">
            <div class="input-group-append show-confirm-password">
              <div class="input-group-text">
                <span class="fas fa-lock" id="confirm-password-lock"></span>
              </div>
            </div>
          </div>

          <!-- Role Dropdown -->
          <div class="input-group mb-3">
            <select id="role" name="role" class="form-control" required>
              <option value="kasir">Kasir</option>
              <option value="admin">Admin</option>
            </select>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user-tag"></span> <!-- Icon for Role -->
              </div>
            </div>
          </div>

          <!-- Back and Register Buttons -->
          <div class="row align-items-center mt-3">
            <div class="col-8 text-start">
              <p class="mb-1">
                <a href="/user" class="text-decoration-none">Kembali</a>
              </p>
            </div>
            <div class="col-4 d-flex justify-content-end">
              <button type="submit" class="btn btn-primary">Submit</button>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>

  <!-- jQuery -->
  <script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
  <!-- Bootstrap 4 -->
  <script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <!-- AdminLTE App -->
  <script src="{{asset('dist/js/adminlte.min.js')}}"></script>

  <script>
    // Toggle password visibility
    $('.show-password').on('click', function(){
      if ($('#password').attr('type') == 'password') {
        $('#password').attr('type', 'text'); 
        $('#password-lock').attr('class', 'fas fa-unlock');
      } else {
        $('#password').attr('type', 'password'); 
        $('#password-lock').attr('class', 'fas fa-lock');
      }
    });

    // Toggle confirm password visibility
    $('.show-confirm-password').on('click', function(){
      if ($('#confirm-password').attr('type') == 'password') {
        $('#confirm-password').attr('type', 'text'); 
        $('#confirm-password-lock').attr('class', 'fas fa-unlock');
      } else {
        $('#confirm-password').attr('type', 'password'); 
        $('#confirm-password-lock').attr('class', 'fas fa-lock');
      }
    });

    // Hilangkan alert setelah 3 detik
    setTimeout(function() {
      $('.alert').fadeOut('slow');
    }, 3000);
  </script>

</body>
</html>
