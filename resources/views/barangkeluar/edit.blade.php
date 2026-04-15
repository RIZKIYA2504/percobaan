<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Barang Keluar</title>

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
            Edit Barang Keluar
        </h1>
    </div>

    <div class="container mt-2">
        <form action="{{ route('barangkeluar.update', $barangkeluar->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            
                            <!-- Kode Barang -->
                            <div class="mb-3 row">
                                <label for="kode" class="col-md-3 col-form-label text-start">Kode Barang</label>
                                <div class="col-md-9">
                                    <input type="varchar" class="form-control" id="kode" name="kode" value="{{ $barangkeluar->kode }}" required>
                                </div>
                            </div>

                            <!-- Nama Barang -->
                            <div class="mb-3 row">
                                <label for="nama_barang" class="col-md-3 col-form-label">Nama Barang</label>
                                <div class="col-md-9">
                                    <input type="varchar" class="form-control" id="nama_barang" name="nama_barang" value="{{ $barangkeluar->nama_barang }}" required>
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="merek" class="col-md-3 col-form-label">merek</label>
                                <div class="col-md-9">
                                    <input type="varchar" class="form-control" id="merek" name="merek" value="{{ $barangkeluar->merek }}" required>
                                </div>
                            </div>


                            <!-- Stok -->
                            <div class="mb-3 row">
                                <label for="stok" class="col-md-3 col-form-label">Stok Barang</label>
                                <div class="col-md-9">
                                    <input type="int" class="form-control" id="stok" name="stok" value="{{ $barangkeluar->stok }}" required>
                                </div>
                            </div>


                           
        

                            <!-- Tanggal Keluar -->
                            <div class="mb-3 row">
                                <label for="tanggal_keluar" class="col-md-3 col-form-label">Tanggal Keluar</label>
                                <div class="col-md-9">
                                    <input type="date" class="form-control" id="tanggal_keluar" name="tanggal_keluar" value="{{ $barangkeluar->tanggal_keluar }}" required>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="form-group">
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary" style="margin-right: 10px;">Update</button>
                                    <a href="{{ route('barangkeluar.index') }}" class="btn btn-info">Back</a>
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
