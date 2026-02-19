<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('loginregister/css/icomoon/style.css') }}">
    <link rel="stylesheet" href="{{ asset('loginregister/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('loginregister/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('loginregister/css/style.css') }}">

    <title>Login</title>
  </head>
  <body>
    <div class="half">
      <div class="bg order-1 order-md-2" style="background-image: url('{{ asset('loginregister/images/bg_3.jpg') }}');"></div>
      <div class="contents order-2 order-md-1">
        <div class="container">
          <div class="row align-items-center justify-content-center">
            <div class="col-md-6">
              <div class="form-block">
                <div class="text-center mb-5">
                  <div class="bg order-1 order-md-2" style="background-image: url('{{ asset('loginregister/images/logo.png') }}'); width: 100%; height: 150px; align-items: center;"></div>
                </div>
                <form action="{{ route('auth.login') }}" method="POST">
                  @csrf
                  <div class="form-group first">
                    <label for="UserEmail">Email</label>
                    <input type="text" class="form-control" id="UserEmail" name="UserEmail" placeholder="Your Email" value="{{ old('UserEmail') }}" required>
                    @error('UserEmail')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group last mb-3">
                    <label for="UserPassword">Password</label>
                    <input type="password" class="form-control" id="UserPassword" name="UserPassword" placeholder="Your Password" required>
                    @error('UserPassword')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="d-sm-flex mb-4 align-items-center">
                    <span class="control">Don't have an account? <a href="{{ route('auth.register') }}" class="forgot-pass">Register</a></span>
                  </div>
                  <input type="submit" value="Login" class="btn btn-block btn-warning">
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
  </body>
</html>
