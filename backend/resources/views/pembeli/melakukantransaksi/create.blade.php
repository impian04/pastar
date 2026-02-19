<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: lightgray">

    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <form action="{{ route('pembeli.melakukantransaksi.store') }}" method="POST" enctype="multipart/form-data">
                        
                            @csrf
                            <input type="hidden" name="BarangID" value="{{$barang->id}}">
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">TransaksiJumlah</label>
                                <input type="number" class="form-control @error('TransaksiJumlah') is-invalid @enderror" name="TransaksiJumlah" value="{{ old('TransaksiJumlah') }}" placeholder="Masukkan TransaksiJumlah">
                            
                                <!-- error message untuk TransaksiJumlah -->
                                @error('TransaksiJumlah')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            {{-- <div>
                                <label>TransaksiTipePembayaran</label>
                                <select class="form-control @error('TransaksiTipePembayaran') is-invalid @enderror" name="TransaksiTipePembayaran" value="{{ old('TransaksiTipePembayaran') }}">
                                    <option selected disabled>Pilih Role</option>
                                    <option value="Penjual">COD</option>
                                    <option value="Pembeli">TF</option>
                                  </select>
                                @error('TransaksiTipePembayaran')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div> --}}
                            {{-- <div class="form-group mb-3">
                                <label class="font-weight-bold">TransaksiGambarBuktiPembayaran</label>
                                <input type="file" class="form-control @error('TransaksiGambarBuktiPembayaran') is-invalid @enderror" name="TransaksiGambarBuktiPembayaran" value="{{ old('TransaksiGambarBuktiPembayaran') }}" placeholder="Masukkan TransaksiGambarBuktiPembayaran">
                            
                                <!-- error message untuk TransaksiGambarBuktiPembayaran -->
                                @error('TransaksiGambarBuktiPembayaran')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">TransaksiKomentar</label>
                                <input type="number" class="form-control @error('TransaksiKomentar') is-invalid @enderror" name="TransaksiKomentar" value="{{ old('TransaksiKomentar') }}" placeholder="Masukkan TransaksiKomentar">
                            
                                <!-- error message untuk TransaksiKomentar -->
                                @error('TransaksiKomentar')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">TransaksiRating</label>
                                <input type="number" class="form-control @error('TransaksiRating') is-invalid @enderror" name="TransaksiRating" value="{{ old('TransaksiRating') }}" placeholder="Masukkan TransaksiRating">
                            
                                <!-- error message untuk TransaksiRating -->
                                @error('TransaksiRating')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div> --}}
                            <a href="{{ route('pembeli.melakukantransaksi.index') }}" class="btn btn-sm btn-dark">Back</a>
                            <button type="submit" class="btn btn-md btn-primary me-3">Ajukan</button>
                            <button type="reset" class="btn btn-md btn-warning">Reset</button>
                        </form> 
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
    {{-- <script>
        CKEDITOR.replace( 'description' );
    </script> --}}
</body>
</html>
