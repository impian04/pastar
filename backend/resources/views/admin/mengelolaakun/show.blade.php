<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Show User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: lightgray"> -->
@extends('layouts.AdminHeaderFooter')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <img src="{{ asset('/storage/users/'.$user->UserGambar) }}" class="rounded" style="width: 100%">
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <h3>{{ $user->UserNama }}</h3>
                        <hr/>
                        <h3>{{ $user->UserRole }}</h3>
                                        <td>{{ $user->UserBuyerStatus }}</td>
                                        <td>{{ $user->UserSellerStatus }}</td>
                                        <td>{{ $user->UserEmail }}</td>
                                        {{-- <td>{{ $user->UserPassword }}</td> --}}
                                        <td>{{ $user->UserNomorTelepon }}</td>
                                        <td>{{ $user->created_at }}</td>
                                        <td>{{ $user->updated_at }}</td>
                        <hr/>
                        <a href="{{ route('admin.mengelolaakun.index') }}" class="btn btn-sm btn-primary">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>