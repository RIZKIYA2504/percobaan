<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            <div class="d-flex justify-content-center">
                <h1 class="text-center fw-normal">{{ $judul }}</h1>
            </div>
            
            <div class="container mt-2">
                <form action="{{ url('pembeli') }}" method="post">
                    @csrf
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card shadow-sm">
                                <div class="card-body p-4">
                                    
                                    <!-- Nama Pelanggan -->
                                    <div class="mb-3 row">
                                        <label for="nama" class="col-md-3 col-form-label text-start">Nama Pelanggan</label>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" id="nama" name="nama" required>
                                        </div>
                                    </div>

                                   <!-- Pilih Barang -->
                                    <div class="mb-3 row align-items-center">
                                        <label for="kode" class="col-md-3 col-form-label text-start">Pilih Barang:</label>
                                        <div class="col-md-9">
                                            <div id="kode-container">
                                                <select name="kode[]" class="form-control">
                                                    <option>Pilih Barang</option>
                                                    @foreach ($databarang as $ba)
                                                        <option value="{{ $ba->kode_barang }}">{{ $ba->kode_barang }} - {{ $ba->nama_barang }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tombol Tambah Data Barang (agar sejajar) -->
                                    <div class="mb-3 row">
                                        <div class="col-md-3"></div> <!-- Spacer untuk sejajar dengan label -->
                                        <div class="col-md-9">
                                            <button type="button" id="add-kode" class="btn btn-info">Tambah Data Barang</button>
                                        </div>
                                    </div>

                                        
                                       
                                    <!-- No HP -->
                                    <div class="mb-3 row">
                                        <label for="hp" class="col-md-3 col-form-label">No HP</label>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" id="hp" name="hp" required>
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
                                            <button type="submit" class="btn btn-primary" style="margin-right: 10px;">Submit</button>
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
        
        <aside class="control-sidebar control-sidebar-dark"></aside>
    </div>

    <script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('dist/js/adminlte.min.js')}}"></script>
    <script> 
       
        const databarang = @json($databarang);
        // Debug: Memeriksa data yang dikirimkan
        console.log(databarang); // Memeriksa format data databarang di konsol

        // Jika databarang bukan array, kita ubah menjadi array menggunakan Object.values()
        const databarangArray = Array.isArray(databarang) ? databarang : Object.values(databarang);

        // Event listener untuk tombol "Tambah Kode Barang"
        document.getElementById('add-kode').addEventListener('click', function() {
    console.log('Tombol diklik!'); // Debug: Mengecek apakah tombol diklik

    const newKodeSelect = document.createElement('select');
    newKodeSelect.name = 'kode[]';
    newKodeSelect.className = 'form-control mb-2';
    newKodeSelect.required = true;

    const defaultOption = document.createElement('option');
    defaultOption.selected = true;
    defaultOption.text = 'Pilih Data Barang';
    newKodeSelect.appendChild(defaultOption);

    // Pastikan databarang berisi data yang benar
    if (Array.isArray(databarangArray)) {
        databarangArray.forEach(function(barang) {
            console.log(barang);  // Debug: Cek setiap item barang

            // Pastikan barang memiliki property yang sesuai
            if (barang.hasOwnProperty('kode_barang') && barang.hasOwnProperty('nama_barang')) {
                const option = document.createElement('option');
                option.value = barang.kode_barang;  
                option.text = barang.kode_barang + ' - ' + barang.nama_barang;
                newKodeSelect.appendChild(option);
            } else {
                console.warn('Data barang tidak memiliki properti yang diharapkan:', barang);
            }
        });
    } else {
        console.error('databarangArray bukan array:', databarangArray);
    }

    // Menambahkan dropdown baru ke dalam container
    const container = document.getElementById('kode-container');
    container.appendChild(newKodeSelect);
});

    </script>
</body>
</html>
