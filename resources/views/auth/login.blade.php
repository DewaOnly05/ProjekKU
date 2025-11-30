<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Login Admin/Guru - Sistem Nilai</title>

    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('library/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">

    <style>
        .login-brand {
            margin-bottom: 25px;
        }
        .login-brand img {
            max-height: 60px;
        }
        .login-brand h4 {
            color: #6777ef;
            font-weight: 700;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div id="app">
        <section class="section">
            <div class="container mt-5">
                <div class="row">
                    <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
                        <div class="login-brand text-center">
                            <i class="fas fa-graduation-cap" style="font-size: 3rem; color: #6777ef;"></i>
                            <h4 class="mt-2">Sistem Input & Rekap Nilai</h4>
                        </div>

                        <div class="card card-primary">
                            <div class="card-header">
                                <h4>Login Admin / Guru</h4>
                            </div>

                            <div class="card-body">
                                <p class="text-muted">Silakan login dengan email dan password Anda</p>

                                @if ($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <strong>Error!</strong>
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                @endif

                                @if (session('status'))
                                    <div class="alert alert-success alert-dismissible fade show">
                                        {{ session('status') }}
                                        <button type="button" class="close" data-dismiss="alert">
                                            <span>&times;</span>
                                        </button>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate="">
                                    @csrf
                                    
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input id="email" type="email" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               name="email" 
                                               value="{{ old('email') }}" 
                                               tabindex="1" 
                                               required 
                                               autofocus 
                                               placeholder="Masukkan email Anda">
                                        @error('email')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <div class="d-block">
                                            <label for="password" class="control-label">Password</label>
                                            @if (Route::has('password.request'))
                                                <div class="float-right">
                                                    <a href="{{ route('password.request') }}" class="text-small">
                                                        Lupa Password?
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                        <input id="password" type="password" 
                                               class="form-control @error('password') is-invalid @enderror" 
                                               name="password" 
                                               tabindex="2" 
                                               required 
                                               placeholder="Masukkan password">
                                        @error('password')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" name="remember" class="custom-control-input" 
                                                   tabindex="3" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="remember">Remember Me</label>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary btn-lg btn-block" tabindex="4">
                                            <i class="fas fa-sign-in-alt"></i> Login
                                        </button>
                                    </div>
                                </form>

                                <div class="text-center mt-4 mb-3">
                                    <div class="text-job text-muted">Login Lainnya</div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <a href="{{ route('parent.login') }}" class="btn btn-outline-warning btn-block">
                                            <i class="fas fa-user-friends"></i> Login Orang Tua
                                        </a>
                                    </div>
                                </div>

                                @if (Route::has('register'))
                                    <div class="mt-3 text-center">
                                        <small class="text-muted">
                                            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
                                        </small>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="simple-footer">
                            Copyright &copy; Sistem Nilai {{ date('Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- General JS Scripts -->
    <script src="{{ asset('library/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('library/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/stisla.js') }}"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
</body>
</html>