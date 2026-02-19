<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('loginregister/fonts/icomoon/style.css') }}">
    <link rel="stylesheet" href="{{ asset('loginregister/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('loginregister/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('loginregister/css/style.css') }}">

    <title>Register</title>
  </head>
  <body>
    <div class="half">
      <div class="bg order-1 order-md-2" style="background-image: url('{{ asset('loginregister/images/bg_1.jpg') }}');"></div>
      <div class="contents order-2 order-md-1">
        <div class="container">
          <div class="row align-items-center justify-content-center">
            <div class="col-md-6">
              <div class="form-block">
                <div class="text-center mb-5">
                  <div class="bg order-1 order-md-2" style="background-image: url('{{ asset('loginregister/images/logo.png') }}'); width: 100%; height: 150px; align-items: center;"></div>
                </div>
                <form action="{{ route('auth.register') }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  <div class="form-group first">
                    <label for="UserNama">Username</label>
                    <input type="text" class="form-control" placeholder="Your Username" id="UserNama" name="UserNama" value="{{ old('UserNama') }}" required>
                    @error('UserNama')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group last mb-3">
                    <label for="UserEmail">Email</label>
                    <input type="email" class="form-control" placeholder="Your email@gmail.com" id="UserEmail" name="UserEmail" value="{{ old('UserEmail') }}" required>
                    @error('UserEmail')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group last mb-3">
                    <label for="UserRole">Role</label>
                    <select name="UserRole" id="UserRole" class="form-control @error('UserRole') is-invalid @enderror" required>
                      <option selected disabled>Pilih Role</option>
                      <option value="Penjual" {{ old('UserRole') == 'Penjual' ? 'selected' : '' }}>Penjual</option>
                      <option value="Pembeli" {{ old('UserRole') == 'Pembeli' ? 'selected' : '' }}>Pembeli</option>
                    </select>
                    @error('UserRole')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group last mb-3">
                    <label for="UserPassword">Password</label>
                    <input type="password" class="form-control" placeholder="Your Password" id="UserPassword" name="UserPassword" required>
                    @error('UserPassword')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group last mb-3">
                    <label for="UserNomorTelepon">No Telp</label>
                    <input type="text" class="form-control" placeholder="xxxx xxxx xxxx" id="UserNomorTelepon" name="UserNomorTelepon" value="{{ old('UserNomorTelepon') }}" required>
                    @error('UserNomorTelepon')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group last mb-3" id="user-nama-toko-div">
                    <label for="UserNamaToko" id="LabelUserNamaToko" style="display: none;">Nama Toko</label>
                    <input type="text" class="form-control" id="UserNamaToko" name="UserNamaToko" value="{{ old('UserNamaToko') }}" style="display: none;">
                    @error('UserNamaToko')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group last mb-3">
                    <label for="UserGambar">Gambar</label>
                    <input type="file" class="form-control" id="UserGambar" name="UserGambar">
                    @error('UserGambar')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="d-sm-flex mb-4 align-items-center">
                    <span class="control">Already have an account? <a href="{{ route('auth.login') }}" class="forgot-pass">Login</a></span>
                  </div>
                  <input type="submit" value="Register" class="btn btn-block btn-warning">
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <script src="{{ asset('loginregister/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('loginregister/js/popper.min.js') }}"></script>
    <script src="{{ asset('loginregister/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('loginregister/js/main.js') }}"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        var userRoleSelect = document.getElementById('UserRole');
        var userNamaTokoInput = document.getElementById('UserNamaToko');
        var userNamaLabelTokoInput = document.getElementById('LabelUserNamaToko');
        
        userNamaTokoInput.style.display = 'none';
        userNamaLabelTokoInput.style.display = 'none';

        userRoleSelect.addEventListener('change', function() {
          if (userRoleSelect.value === 'Penjual') {
            userNamaTokoInput.style.display = 'block';
            userNamaLabelTokoInput.style.display = 'block';
          } else {
            userNamaTokoInput.style.display = 'none';
            userNamaLabelTokoInput.style.display = 'none';
          }
        });
      });
    </script>
  </body>
</html>
