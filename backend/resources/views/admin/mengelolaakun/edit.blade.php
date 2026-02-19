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
@extends('layouts.AdminHeaderFooter')

@section('content')

    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <form action="{{ route('admin.mengelolaakun.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        
                            @csrf
                            @method('PUT')
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">UserNama</label>
                                <input type="text" class="form-control @error('UserNama') is-invalid @enderror" name="UserNama" value="{{ old('UserNama') }}" placeholder="Masukkan UserNama">
                            
                                <!-- error message untuk UserNama -->
                                @error('UserNama')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">UserRole</label>
                                {{-- <input type="text" class="form-control @error('UserRole') is-invalid @enderror" name="UserRole" value="{{ old('UserRole') }}" placeholder="Masukkan UserRole"> --}}
                                <select class="form-control @error('UserRole') is-invalid @enderror" name="UserRole" value="{{ old('UserRole') }}">
                                    <option selected disabled>Pilih Role</option>
                                    <option value="Penjual">Penjual</option>
                                    <option value="Pembeli">Pembeli</option>
                                  </select>
                            
                                <!-- error message untuk UserRole -->
                                @error('UserRole')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            {{-- <div class="form-group mb-3">
                                <label class="font-weight-bold">UserBuyerStatus</label>
                                <input type="text" class="form-control @error('UserBuyerStatus') is-invalid @enderror" name="UserBuyerStatus" value="{{ old('UserBuyerStatus') }}" placeholder="Masukkan UserBuyerStatus">
                            
                                <!-- error message untuk UserBuyerStatus -->
                                @error('UserBuyerStatus')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">UserSellerStatus</label>
                                <input type="text" class="form-control @error('UserSellerStatus') is-invalid @enderror" name="UserSellerStatus" value="{{ old('UserSellerStatus') }}" placeholder="Masukkan UserSellerStatus">
                            
                                <!-- error message untuk UserSellerStatus -->
                                @error('UserSellerStatus')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div> --}}
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">UserEmail</label>
                                <input type="text" class="form-control @error('UserEmail') is-invalid @enderror" name="UserEmail" value="{{ old('UserEmail') }}" placeholder="Masukkan UserEmail">
                            
                                <!-- error message untuk UserEmail -->
                                @error('UserEmail')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">UserPassword</label>
                                <input type="text" class="form-control @error('UserPassword') is-invalid @enderror" name="UserPassword" value="{{ old('UserPassword') }}" placeholder="Masukkan UserPassword">
                            
                                <!-- error message untuk UserPassword -->
                                @error('UserPassword')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">UserNomorTelepon</label>
                                <input type="text" class="form-control @error('UserNomorTelepon') is-invalid @enderror" name="UserNomorTelepon" value="{{ old('UserNomorTelepon') }}" placeholder="Masukkan UserNomorTelepon">
                            
                                <!-- error message untuk UserNomorTelepon -->
                                @error('UserNomorTelepon')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">UserGambar</label>
                                <input type="file" class="form-control @error('UserGambar') is-invalid @enderror" name="UserGambar">
                            
                                <!-- error message untuk UserGambar -->
                                @error('UserGambar')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <a href="{{ route('admin.mengelolaakun.index') }}" class="btn btn-sm btn-dark">Back</a>
                            <button type="submit" class="btn btn-md btn-primary me-3">Update</button>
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