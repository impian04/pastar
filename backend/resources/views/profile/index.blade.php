@extends('layouts.HomeHeaderFooter')

@section('content')
<div class="container mb-5">
    <div class="section-title">
        <h2>Informasi Akun</h2>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body text-center">
                    @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                    @endif
                    <img src="{{ asset('/storage/users/' . auth()->user()->UserGambar) }}" class="rounded-circle" alt="Profile Image" width="150">
                    <h3 class="mt-3">{{ auth()->user()->UserNama }}</h3>
                    <p>{{ auth()->user()->UserEmail }}</p>
                    <p>{{ auth()->user()->UserNomorTelepon }}</p>
                    <button class="btn btn-primary" data-toggle="modal" data-target="#editProfileModal">Ubah Profil</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" role="dialog" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProfileModalLabel">Ubah Profil</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('profile.update', auth()->user()->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="UserNama">Nama</label>
                        <input type="text" name="UserNama" id="UserNama" class="form-control" value="{{ auth()->user()->UserNama }}" required>
                    </div>
                    <div class="form-group">
                        <label for="UserEmail">Email</label>
                        <input type="email" name="UserEmail" id="UserEmail" class="form-control" value="{{ auth()->user()->UserEmail }}" required>
                    </div>
                    <div class="form-group">
                        <label for="UserNomorTelepon">Nomor Telepon</label>
                        <input type="text" name="UserNomorTelepon" id="UserNomorTelepon" class="form-control" value="{{ auth()->user()->UserNomorTelepon }}">
                    </div>
                    <div class="form-group">
                        <label for="UserPassword">Password (kosongkan jika tidak ingin mengubah)</label>
                        <input type="password" name="UserPassword" id="UserPassword" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="UserPassword_confirmation">Konfirmasi Password</label>
                        <input type="password" name="UserPassword_confirmation" id="UserPassword_confirmation" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="UserGambar">Gambar Profil</label>
                        <input type="file" name="UserGambar" id="UserGambar" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
