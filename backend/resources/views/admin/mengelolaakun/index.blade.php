<!-- 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: lightgray"> -->
@extends('layouts.AdminHeaderFooter')

@section('content')
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div>
                    <h3 class="text-center my-4">Data Users</h3>
                    <hr>
                </div>
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <a href="{{ route('admin.mengelolaakun.create') }}" class="btn btn-md btn-success mb-3">Tambah user</a>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">UserID</th>
                                    <th scope="col">UserNama</th>
                                    <th scope="col">UserRole</th>
                                    {{-- <th scope="col">UserBuyerStatus</th>
                                    <th scope="col">UserSellerStatus</th>
                                    <th scope="col">UserEmail</th>
                                    <th scope="col">UserPassword</th>
                                    <th scope="col">UserNomorTelepon</th>
                                    <th scope="col">UserGambar</th>
                                    <th scope="col">CreatedAt</th>
                                    <th scope="col">UpdatedAt</th> --}}
                                    <th scope="col" style="width: 20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                    <tr>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->UserNama }}</td>
                                        <td>{{ $user->UserRole }}</td>
                                        {{-- <td>{{ $user->UserBuyerStatus }}</td>
                                        <td>{{ $user->UserSellerStatus }}</td>
                                        <td>{{ $user->UserEmail }}</td>
                                        <td>{{ $user->UserPassword }}</td>
                                        <td>{{ $user->UserNomorTelepon }}</td>
                                        <td class="text-center">
                                            <img src="{{ asset('/storage/users/'.$user->UserGambar) }}" class="rounded" style="width: 150px">
                                        </td> --}}
                                        {{-- <td>{{ $user->created_at }}</td>
                                        <td>{{ $user->updated_at }}</td> --}}
                                        <td class="text-center">
                                            <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{ route('admin.mengelolaakun.destroy', $user->id) }}" method="POST">
                                                <a href="{{ route('admin.mengelolaakun.show', $user->id) }}" class="btn btn-sm btn-dark">Show</a>
                                                <a href="{{ route('admin.mengelolaakun.edit', $user->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <div class="alert alert-danger">
                                        Data users belum Tersedia.
                                    </div>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $users->links() }}
                        <a href="{{ route('admin.index') }}" class="btn btn-sm btn-primary">Back</a>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
@endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        //message with sweetalert
        @if(session('success'))
            Swal.fire({
                icon: "success",
                title: "BERHASIL",
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @elseif(session('error'))
            Swal.fire({
                icon: "error",
                title: "GAGAL!",
                text: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @endif

    </script>

</body>
</html>