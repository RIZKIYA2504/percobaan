<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Barang Keluar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('dist/css/adminlte.min.css')}}">
</head>
<body class="hold-transition sidebar-mini layout-fixed bg-light">
<div class="wrapper">

    @include('layout._navbar')
    @include('layout._sidebar')

    <!-- Main Content Section -->
  <div class="content-wrapper">
    <div class="d-flex justify-content-center">
        <h1 class="text-center fw-normal">

                Tambah Barang Keluar
          
        </h1>
    </div>
    
    <!-- Add space between the title and form -->
    <div class="container mt-2">
        <!-- Form Section -->
        <form action="{{url('simpanbarangkeluar') }}" method="POST">
            @csrf
            <div class="row justify-content-center">
                <div class="col-md-8"> <!-- Memperbesar form menjadi col-md-8 -->
                    <div class="card shadow-sm">
                        <div class="card-body p-4"> <!-- Menambahkan padding untuk memperbesar ruang dalam form -->

                                <!-- Kode Barang -->
                                <div class="mb-3 row">
                                    <label for="kode" class="col-md-3 col-form-label text-start">Nama Barang</label>
                                    <div class="col-md-9">
                                        <select name="kode"  class="form-control" id="">
                                            <option>Pilih Barang</option>
                                            @foreach ($barang as $ba)                                            
                                            <option value="{{$ba->kode_barang}}">{{$ba->kode_barang}}-{{$ba->nama_barang}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                                <!-- Nama Barang -->
                               


                                {{-- <div class="mb-3 row">
                                    <label for="merek" class="col-md-3 col-form-label">merek</label>
                                    <div class="col-md-9">
                                        <input type="text" class="form-control" id="merek" name="merek" value="{{ isset($barangkeluar) ? $barangkeluar->merek : old('merek') }}" required>
                                    </div>
                                </div> --}}
                                
                                <!-- Stok -->
                                <div class="mb-3 row">
                                    <label for="stok" class="col-md-3 col-form-label">Stok</label>
                                    <div class="col-md-9">
                                        <input type="int" class="form-control" id="stok" name="stok" value="{{ isset($barangkeluar) ? $barangkeluar->stok : old('stok') }}" required>
                                    </div>
                                </div>

                                {{-- <div class="mb-3 row">
                                    <label for="harga" class="col-md-3 col-form-label">harga</label>
                                    <div class="col-md-9">
                                        <input type="int" class="form-control" id="harga" name="harga" value="{{ isset($barangkeluar) ? $barangkeluar->harga : old('harga') }}" required>
                                    </div>
                                </div> --}}
                                
                                <!-- Tanggal Keluar -->
                                <div class="mb-3 row">
                                    <label for="tanggal_keluar" class="col-md-3 col-form-label">Tanggal Keluar</label>
                                    <div class="col-md-9">
                                        <input type="date" class="form-control" id="tanggal_keluar" name="tanggal_keluar" value="{{ isset($barangkeluar) ? $barangkeluar->tanggal_keluar : old('tanggal_keluar') }}" required>
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="form-group">
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary" style="margin-right: 10px;">
                                          
                                                Submit
                                         
                                        </button>
                                        <a href="{{ route('barangkeluar.index') }}" class="btn btn-info">
                                            Back
                                        </a>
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
<script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- DataTables & Plugins -->
<script src="{{asset('plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script src="{{asset('plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{asset('plugins/jszip/jszip.min.js')}}"></script>
<script src="{{asset('plugins/pdfmake/pdfmake.min.js')}}"></script>
<script src="{{asset('plugins/pdfmake/vfs_fonts.js')}}"></script>
<script src="{{asset('plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
<script src="{{asset('plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
<script src="{{asset('plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('dist/js/adminlte.min.js')}}"></script>

</body>
</html>
