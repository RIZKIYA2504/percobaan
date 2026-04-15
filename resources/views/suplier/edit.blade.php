<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Supplier</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
  <link rel="stylesheet" href="{{asset('dist/css/adminlte.min.css')}}">
</head>
<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">
  @include('layout._navbar')
  @include('layout._sidebar')

  <div class="content-wrapper">
    <div class="d-flex justify-content-center">
        <h1 class="text-center fw-normal">
            Edit Supplier
        </h1>
    </div>

    <div class="container mt-2">
        <form action="{{ url('suplier', $rec->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">

                            <!-- Nama Supplier -->
                            <div class="mb-3 row">
                                <label for="nama_supplier" class="col-md-3 col-form-label text-start">Nama Supplier</label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" id="nama_supplier" name="nama_supplier" value="{{ $rec->nama_supplier }}" required>
                                </div>
                            </div>

                            <!-- nohp -->
                            <div class="mb-3 row">
                                <label for="nohp" class="col-md-3 col-form-label">NoHp</label>
                                <div class="col-md-9">
                                    <input type="varchar" step="0.01" class="form-control" id="nohp" name="nohp" value="{{ $rec->nohp }}" required>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="mb-3 row">
                                <label for="email" class="col-md-3 col-form-label">Email</label>
                                <div class="col-md-9">
                                    <input type="varchar" class="form-control" id="email" name="email" value="{{ $rec->email }}" required>
                                </div>  
                            </div>


                              <!-- alamat -->
                              <div class="mb-3 row">
                                <label for="alamat" class="col-md-3 col-form-label">Alamat</label>
                                <div class="col-md-9">
                                    <input type="varchar" class="form-control" id="alamat" name="alamat" value="{{ $rec->alamat }}" required>
                                </div>  
                            </div>
                            <!-- Submit Button -->
                            <div class="form-group">
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary" style="margin-right: 10px;">Submit</button>
                                    <a href="{{ route('suplier.index') }}" class="btn btn-info">Back</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
  </div>

  <aside class="control-sidebar control-sidebar-dark">
  </aside>
</div>

<script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
<script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('dist/js/adminlte.min.js')}}"></script>

</body>
</html>
