<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Barang</title>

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
        <h1 class="text-center fw-normal">Edit Barang</h1>
    </div>

    <div class="container mt-2">
        <form action="{{ route('databarang.update', $rec->id_barang) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">

                             <!-- Pilih Supplier -->
                            <div class="mb-3 row">
                                <label for="nama_supplier" class="col-md-3 col-form-label">Pilih Supplier</label>
                                <div class="col-md-9">
                                    <select name="nama_supplier" class="form-control" required>
                                    <option value="{{$rec->nama_supplier}}">{{$rec->nama_supplier}}
                                    </option>
                                        @foreach ($suplier as $sp)
                                            <option value="{{ $sp->nama_supplier }}" 
                                                {{ old('nama_supplier', $rec->nama_supplier) == $sp->nama_supplier ? 'selected' : '' }}>
                                                {{ $sp->nama_supplier }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            
                            <!-- Kode Barang -->
                            <div class="mb-3 row">
                                <label for="kode_barang" class="col-md-3 col-form-label">Kode Barang</label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $rec->kode_barang) }}" required>
                                </div>
                            </div>

                            <!-- Nama Barang -->
                            <div class="mb-3 row">
                                <label for="nama_barang" class="col-md-3 col-form-label">Nama Barang</label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $rec->nama_barang) }}" required>
                                </div>
                            </div>

                            <!-- Merk Barang -->
                            <div class="mb-3 row">
                                <label for="merek_barang" class="col-md-3 col-form-label">Merk Barang</label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" id="merek_barang" name="merek_barang" value="{{ old('merek_barang', $rec->merek_barang) }}" required>
                                </div>
                            </div>


                            <!-- Harga Barang -->
                            <div class="mb-3 row">
                                <label for="harga_barang" class="col-md-3 col-form-label">Harga Barang</label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" id="harga_barang" name="harga_barang" value="{{ $rec->harga_barang }}" required>
                                </div>
                            </div>

                             

                            <!-- Submit Button -->
                            <div class="form-group">
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary" style="margin-right: 10px;">Update</button>
                                    <a href="{{ route('databarang.index') }}" class="btn btn-info">Back</a>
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