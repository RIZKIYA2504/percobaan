<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Servis</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
  <link rel="stylesheet" href="{{asset('dist/css/adminlte.min.css')}}">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  @include('layout._navbar')
  @include('layout._sidebar')

  <div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <h1 class="text-center mb-3">Data Servis</h1>
            <a href="{{ route('pembeli.create') }}" class="btn btn-primary mb-3">
                <i class="fas fa-plus"></i> Tambah Data
            </a>
            <table id="example1" class="table table-bordered border-dark table-striped">
                <thead class="bg-primary text-white">
                    <tr>
                        <th class="text-center align-middle">No</th>
                        <th class="text-center align-middle">Nama Pelanggan</th>
                        <th class="text-center align-middle">Nama Barang</th>
                        <th class="text-center align-middle">No HP</th>
                        <th class="text-center align-middle">tanggal servis</th>
                        <th class="text-center align-middle">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                        @php
                            $rec = DB::table('pembeli')
                            ->leftJoin('databarang', 'pembeli.kode', '=', 'databarang.nama_barang')
                            ->select('pembeli.*', 'databarang.nama_barang as nama_databarang' )
                                ->get();
                        @endphp
                        @foreach ($rec as $value)
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td class="text-center align-middle">{{ $value->nama }}</td>
                            
                    
                            <!-- Menampilkan Kode Barang secara Horizontal -->
                            <td class="text-left align-middle">
                                @php
                                    $kodeBarang = json_decode($value->kode, true);
                                @endphp
                            
                                @if (is_array($kodeBarang) && !empty($kodeBarang))
                                    <ul class="list-unstyled">
                                        @foreach ($kodeBarang as $kode)
                                            @php
                                                $barang = DB::table('databarang')->where('kode_barang', $kode)->first();
                                            @endphp
                                            <li>{{ $barang ? $barang->nama_barang : 'Barang tidak ditemukan' }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <div>{{ $value->nama_databarang ?? 'Barang tidak ditemukan' }}</div>
                                @endif
                            </td>
                            
                            
                            <td class="text-center align-middle">{{ $value->hp }}</td>
                    
                            <!-- Menampilkan Tanggal Servis -->
                            <td class="text-center align-middle">
                                @if (!empty($value->tanggal_servis) && $value->tanggal_servis != '0000-00-00')
                                    {{ date('d-m-Y', strtotime($value->tanggal_servis)) }}
                                @else
                                    -
                                @endif
                            </td>
                    
                            <td class="text-center align-middle">
                                    <!-- Tombol Edit -->
                                    <a href="{{ url('pembeli/' . $value->id . '/edit') }}" class="btn btn-warning btn-sm mx-2">
                                        <i class="fas fa-edit"></i>
                                    </a>
                    
                                    @if (auth()->user()->role != 'kasir')
                                    <!-- Tombol Delete -->
                                    <form action="{{ url('pembeli/' . $value->id) }}" method="post" style="display:inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm mx-2">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>                          
                        </tr>
                        @endforeach
                    </tbody>
                    
                    </table>
                    
                        </div>
                    </div>
                </div>
            </div>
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
                    title: "Laporan Data Servis Central Motor",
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
                                { text: 'Laporan Data Servis Central Motor\n', fontSize: 16, bold: true },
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
                    title: "<h2 style='text-align: center; font-weight: bold;'>Laporan Data Servis Central Motor</h2>",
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
