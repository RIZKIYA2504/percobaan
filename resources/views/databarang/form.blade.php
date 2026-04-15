<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Tambah Barang</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
</head>
<body class="hold-transition sidebar-mini layout-fixed bg-light">
<div class="wrapper">

    @include('layout._navbar')
    @include('layout._sidebar')

    <!-- Main Content Section -->
    <div class="content-wrapper">
        <div class="d-flex justify-content-center mt-4">
            <h1 class="text-center fw-normal">Tambah Barang</h1>
        </div>
        
        <!-- Form Section -->
        <div class="container mt-4">
            <form action="{{ route('simpanbarang') }}" method="POST">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-md-8"> <!-- Memperbesar form -->
                        <div class="card shadow-sm">
                            <div class="card-body p-4"> <!-- Padding lebih besar untuk form -->

                                <!-- Pilih Supplier -->
                                <div class="mb-3 row">
                                    <label for="nama_supplier" class="col-md-3 col-form-label">Pilih Supplier</label>
                                    <div class="col-md-9">
                                        <select name="nama_supplier" class="form-control" required>
                                            <option value="">Pilih Supplier</option>
                                            @foreach ($suplier as $sp)
                                                <option value="{{ $sp->nama_supplier }}">{{ $sp->nama_supplier }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Kode Barang -->
                                <div class="mb-3 row">
                                    <label for="kode_barang" class="col-md-3 col-form-label">Kode Barang</label>
                                    <div class="col-md-9">
                                        <input type="text" class="form-control" id="kode_barang" name="kode_barang" required>
                                    </div>
                                </div>
                                
                                <!-- Nama Barang -->
                                <div class="mb-3 row">
                                    <label for="nama_barang" class="col-md-3 col-form-label">Nama Barang</label>
                                    <div class="col-md-9">
                                        <input type="text" class="form-control" id="nama_barang" name="nama_barang" required>
                                    </div>
                                </div>

                                <!-- Merek -->
                                <div class="mb-3 row">
                                    <label for="merek_barang" class="col-md-3 col-form-label">Merek</label>
                                    <div class="col-md-9">
                                        <input type="text" class="form-control" id="merek_barang" name="merek_barang" required>
                                    </div>
                                </div>
                                
                                <!-- Stok -->
                                <div class="mb-3 row">
                                    <label for="stok_barang" class="col-md-3 col-form-label">Stok</label>
                                    <div class="col-md-9">
                                        <input type="number" class="form-control" id="stok_barang" name="stok_barang" required>
                                    </div>
                                </div>

                                <!-- Harga -->
                                <div class="mb-3 row">
                                    <label for="harga_barang" class="col-md-3 col-form-label">Harga</label>
                                    <div class="col-md-9">
                                        <input type="number" class="form-control" id="harga_barang" name="harga_barang" required>
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="form-group">
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary me-2">Submit</button>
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

</div>

<!-- jQuery -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- DataTables & Plugins -->
<script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ asset('plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ asset('plugins/pdfmake/vfs_fonts.js') }}"></script>
<script src="{{ asset('plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

</body>
</html>
