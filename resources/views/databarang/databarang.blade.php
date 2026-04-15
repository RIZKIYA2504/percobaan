<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Barang</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="{{asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css')}}">
  <link rel="stylesheet" href="{{asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
  <link rel="stylesheet" href="{{asset('plugins/jqvmap/jqvmap.min.css')}}">
  <link rel="stylesheet" href="{{asset('dist/css/adminlte.min.css')}}">
  <link rel="stylesheet" href="{{asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">
  <link rel="stylesheet" href="{{asset('plugins/daterangepicker/daterangepicker.css')}}">
  <link rel="stylesheet" href="{{asset('plugins/summernote/summernote-bs4.min.css')}}">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <style>
    /* Highlight low-stock rows with a background color */
    .low-stock {
        background-color: #ff5555 !important; /* Red background for low stock */
        color: #ffffff !important; /* White text for better visibility */
    }
</style>
        

  @include('layout._navbar')
  @include('layout._sidebar')

  <div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <h1 class="text-center mb-3">{{ $judul }}</h1>

            <!-- Notifikasi jika ada barang dengan stok kurang dari 50 -->
            @if ($databarang->where('stok_barang', '<', 50)->count() > 0)
            <div class="alert alert-danger text-center">
                <i class="fas fa-exclamation-triangle"></i> Beberapa barang memiliki stok kurang dari 50. Segera lakukan restock!
            </div>
            @endif
            
            @if (auth()->user()->role != 'kasir')
            <a href="{{ route('databarang.create') }}" class="btn btn-primary mb-3">
                <i class="fas fa-plus"></i> Tambah Data
            </a>
            @endif

              <table id="example1" class="table table-bordered border-dark table-striped">
                <thead class="bg-primary text-white">
                    <tr>
                        <th class="text-center align-middle">No</th>
                        <th class="text-center align-middle">Nama Supplier</th>
                        <th class="text-center align-middle">Kode Barang</th>
                        <th class="text-center align-middle">Nama Barang</th>
                        <th class="text-center align-middle">Merk Barang</th>
                        <th class="text-center align-middle">Stok Barang</th>
                        <th class="text-center align-middle">Harga Barang</th>
                        @if (auth()->user()->role != 'kasir')
                        <th class="text-center align-middle">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @php
                    $rec = DB::table('databarang')
                    ->leftJoin('suplier', 'databarang.nama_supplier', '=', 'suplier.nama_supplier')
                    ->select('databarang.*', 'suplier.nama_supplier as nama_supplier')
                    ->get();
                @endphp

                    @foreach ($databarang->sortBy('stok_barang') as $barang)
                        <tr class="text-center {{ $barang->stok_barang < 50 ? 'low-stock' : '' }}">
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td class="text-center align-middle text-nowrap">{{ $barang->nama_supplier }}</td>
                            <td class="text-center align-middle text-nowrap">{{ $barang->kode_barang }}</td>
                            <td class="text-center align-middle text-nowrap">{{ $barang->nama_barang }}</td>
                            <td class="text-center align-middle text-nowrap">{{ $barang->merek_barang }}</td>
                            <td class="text-center align-middle text-nowrap">{{ $barang->stok_barang }}</td>
                            <td class="text-center align-middle text-nowrap">
                                {{ number_format($barang->harga_barang, 0, ',', '.') }}
                            </td>

                            @if (auth()->user()->role != 'kasir')
                            <td class="text-center">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <a href="{{ route('databarang.edit', $barang->id_barang) }}" class="btn btn-warning btn-sm mx-2">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                <form action="{{ route('databarang.destroy', $barang->id_barang) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm mx-2">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form> 
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
                </div>
            </div>
        </section>
    </div>
</div>

<aside class="control-sidebar control-sidebar-dark">
</aside>
</div>

 <!-- jQuery -->
 <script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
 <!-- Bootstrap 4 -->
 <script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
 <!-- DataTables  & Plugins -->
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
 
 <!-- jQuery -->
 <script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
 <!-- Bootstrap 4 -->
 <script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
 <!-- DataTables  & Plugins -->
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
 <style>
   /* Custom styling for the search input */
   .dataTables_filter input {
       width: 300px;
       padding: 5px;
       font-size: 14px;
   }

   /* Align the search form to the right */
   .dataTables_filter {
       text-align: right;
   }

   /* Move pagination (Previous & Next) to the right */
   .dataTables_paginate {
       display: flex;
       justify-content: flex-end; /* Geser ke kanan */
   }
</style>

<script>
    $(document).ready(function () {
        let table1 = $("#example1").DataTable({
            responsive: true,
            lengthMenu: [[5, 10, 100, -1], [5, 10, 100, "All"]],
            searching: true,
            paging: true,
            info: true,
            buttons: [
                {
                    extend: "excelHtml5",
                    title: "Laporan Data Barang Central Motor",
                    messageTop: "Jl. Raya Minas - Perawang, Kec. Tualang, Kabupaten Siak, Riau 28685",
                    exportOptions: { columns: ':visible' }
                },
                {
                    extend: "pdfHtml5",
                    title: "",
                    messageTop: "",
                    customize: function (doc) {
                        doc.pageMargins = [40, 40, 40, 60];
                        doc.content.splice(0, 0, {
                            margin: [0, 0, 0, 10],
                            alignment: 'center',
                            text: [
                                { text: 'Laporan Data Barang Central Motor\n', fontSize: 16, bold: true },
                                { text: 'Jl. Raya Minas - Perawang, Kec. Tualang, Kabupaten Siak, Riau 28685\n\n', fontSize: 12 }
                            ]
                        });
                        var table = doc.content[doc.content.length - 1];
                        table.layout = 'lightHorizontalLines';
                        table.alignment = 'center';
                        doc.styles.tableBody = { fontSize: 10 };
                    },
                    exportOptions: { columns: ':visible' }
                },
                {
                    extend: "print",
                    title: "<h2 style='text-align: center; font-weight: bold;'>Laporan Data Barang Central Motor</h2>",
                    messageTop: "<p style='text-align: center; font-size: 14px;'>Jl. Raya Minas - Perawang, Kec. Tualang, Kabupaten Siak, Riau 28685</p>",
                    exportOptions: { columns: ':visible' }
                }
            ],
            language: {
                info: "Showing entries _START_ to _END_ of _TOTAL_",
                lengthMenu: "Show entries _MENU_",
                paginate: { previous: "Prev", next: "Next" }
            }
        });

        // Pindahkan tombol ke atas sebelum elemen .dataTables_length
        table1.buttons().container().prependTo('#example1_wrapper .col-md-6:eq(0)');
    });
</script>

</body>
</html>
