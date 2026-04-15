<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit User</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
  <link rel="stylesheet" href="{{asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
  <link rel="stylesheet" href="{{asset('dist/css/adminlte.min.css')}}">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="#"><b>Central</b>Motor</a>
  </div>
  <div class="card">
    <div class="card-body login-card-body">
      @error('email')
            <div class="alert alert-danger">{{ $message }}</div>
      @enderror

      <p class="login-box-msg">Edit User</p>

      <form action="{{ url('user',$rec->id) }}" method="post">
        @csrf
        @method('PUT')

        <div class="input-group mb-3">
          <input type="text" name="name" class="form-control" placeholder="Name" value="{{ $rec->name }}">
          <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-user"></span>
            </div>
          </div>
        </div>

        <!-- Email Input -->
        <div class="input-group mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email', $rec->email) }}">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-envelope"></span>
                </div>
            </div>
        </div>

      <!-- Role -->
    <div class="input-group mb-3">
        <select id="role" name="role" class="form-control" required>
            <option value="kasir" {{ $rec->role == 'kasir' ? 'selected' : '' }}>Kasir</option>
            <option value="admin" {{ $rec->role == 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
        <div class="input-group-append">
        <div class="input-group-text">
            <span class="fas fa-user-tag"></span> <!-- Ikon untuk Role -->
        </div>
        </div>
    </div>
  
        <!-- Status -->
    <div class="input-group mb-3">
        <select id="status" name="status" class="form-control" required>
            <option value="verify" {{ $rec->status == 'verify' ? 'selected' : '' }}>Verify</option>
            <option value="active" {{ $rec->status == 'active' ? 'selected' : '' }}>Active</option>
            <option value="banned" {{ $rec->status == 'banned' ? 'selected' : '' }}>Banned</option>
        </select>
        <div class="input-group-append">
        <div class="input-group-text">
            <span class="fas fa-check-circle"></span> <!-- Ikon untuk Status -->
        </div>
        </div>
    </div>
  
        
    <div class="row align-items-center mt-3">
        <div class="col-8 text-start">
            <p class="mb-1">
                <a href="/user" class="text-decoration-none">Kembali</a>
            </p>
        </div>
        <div class="col-4 d-flex justify-content-end"> <!-- Menggunakan d-flex dan justify-content-end -->
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </div>
    </div>
  </div>
</div>

<script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
<script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('dist/js/adminlte.min.js')}}"></script>
</body>
</html>