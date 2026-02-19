<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: lightgray"> -->
@extends('layouts.PenjualHeaderFooter')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <form action="{{ route('penjual.mengelolabarang.store') }}" method="POST" enctype="multipart/form-data">
                        
                            @csrf
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">BarangNama</label>
                                <input type="text" class="form-control @error('BarangNama') is-invalid @enderror" name="BarangNama" value="{{ old('BarangNama') }}" placeholder="Masukkan BarangNama">
                            
                                <!-- error message untuk BarangNama -->
                                @error('BarangNama')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">BarangHarga</label>
                                <input type="number" class="form-control @error('BarangHarga') is-invalid @enderror" name="BarangHarga" value="{{ old('BarangHarga') }}" placeholder="Masukkan BarangHarga">
                            
                                <!-- error message untuk BarangHarga -->
                                @error('BarangHarga')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">BarangDeskripsi</label>
                                <input type="text" class="form-control @error('BarangDeskripsi') is-invalid @enderror" name="BarangDeskripsi" value="{{ old('BarangDeskripsi') }}" placeholder="Masukkan BarangDeskripsi">
                            
                                <!-- error message untuk BarangDeskripsi -->
                                @error('BarangDeskripsi')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            {{-- <div class="form-group mb-3">
                                <label class="font-weight-bold">BarangKategori</label>
                                <select class="form-control @error('BarangKategori') is-invalid @enderror" name="BarangKategori" value="{{ old('BarangKategori') }}">
                                    <option selected disabled>Pilih Kategori</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                  </select>
                            
                                <!-- error message untuk BarangKategori -->
                                @error('BarangKategori')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div> --}}
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">BarangGambar</label>
                                <input type="file" class="form-control @error('BarangGambar') is-invalid @enderror" name="BarangGambar">
                            
                                <!-- error message untuk BarangGambar -->
                                @error('BarangGambar')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <a href="{{ route('penjual.mengelolabarang.index') }}" class="btn btn-sm btn-dark">Back</a>
                            <button type="submit" class="btn btn-md btn-primary me-3">Save</button>
                            <button type="reset" class="btn btn-md btn-warning">Reset</button>
                        </form> 
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
    {{-- <script>
        CKEDITOR.replace( 'description' );
    </script> --}}
</body>
</html>