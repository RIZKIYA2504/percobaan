<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Pembeli</title>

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
            Edit Pembeli
        </h1>
    </div>

    <div class="container mt-2">
        <form action="{{ url('pembeli/' . $rec->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">

                            <!-- Nama Pembeli -->
                            <div class="mb-3 row">
                                <label for="nama" class="col-md-3 col-form-label text-start">Nama Pelanggan</label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $rec->nama) }}" required>
                                </div>
                            </div>

                           
                           <!-- Pilih Barang -->
<div class="mb-3 row align-items-center">
    <label for="kode" class="col-md-3 col-form-label text-start">Pilih Barang:</label>
    <div class="col-md-9">
        <div id="kode-container">
            @php
                $selectedKode = json_decode($rec->kode, true) ?? []; // Ambil barang yang sudah dipilih
            @endphp
            
            @if (is_array($selectedKode) && !empty($selectedKode))
                @foreach ($selectedKode as $kode)
                    <select name="kode[]" class="form-control mb-2">
                        <option>Pilih Barang</option>
                        @foreach ($databarang as $ba)
                            <option value="{{ $ba->kode_barang }}" 
                                {{ $ba->kode_barang == $kode ? 'selected' : '' }}>
                                {{ $ba->kode_barang }} - {{ $ba->nama_barang }}
                            </option>
                        @endforeach
                    </select>
                @endforeach
            @else
                <select name="kode[]" class="form-control">
                    <option>Pilih Barang</option>
                    @foreach ($databarang as $ba)
                        <option value="{{ $ba->kode_barang }}">{{ $ba->kode_barang }} - {{ $ba->nama_barang }}</option>
                    @endforeach
                </select>
            @endif
        </div>
    </div>
</div>

<!-- Tombol Tambah Data Barang -->
<div class="mb-3 row">
    <div class="col-md-3"></div>
    <div class="col-md-9">
        <button type="button" id="add-kode" class="btn btn-info">Tambah Data Barang</button>
    </div>
</div>


                            <!-- No HP -->
                            <div class="mb-3 row">
                                <label for="hp" class="col-md-3 col-form-label">No HP</label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" id="hp" name="hp" value="{{ old('hp', $rec->hp) }}" required>
                                </div>
                            </div>

                             <!-- Tanggal servis -->
                             <div class="mb-3 row">
                                <label for="tanggal_servis" class="col-md-3 col-form-label">Tanggal servis</label>
                                <div class="col-md-9">
                                    <input type="date" class="form-control" id="tanggal_servis" name="tanggal_servis" >
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group">
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary" style="margin-right: 10px;">Update</button>
                                    <a href="{{ route('pembeli.index') }}" class="btn btn-info">Back</a>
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

<script>
    const databarang = @json($databarang);

    document.getElementById('add-kode').addEventListener('click', function() {
        const newKodeSelect = document.createElement('select');
        newKodeSelect.name = 'kode[]';
        newKodeSelect.className = 'form-control mb-2';
        newKodeSelect.required = true;

        const defaultOption = document.createElement('option');
        defaultOption.selected = true;
        defaultOption.text = 'Pilih Data Barang';
        newKodeSelect.appendChild(defaultOption);

        databarang.forEach(function(barang) {
            const option = document.createElement('option');
            option.value = barang.kode_barang;
            option.text = barang.kode_barang + ' - ' + barang.nama_barang;
            newKodeSelect.appendChild(option);
        });

        document.getElementById('kode-container').appendChild(newKodeSelect);
    });
</script>

</body>
</html>
