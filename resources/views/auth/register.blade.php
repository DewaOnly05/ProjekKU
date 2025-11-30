<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Register - Sistem Nilai</title>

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
                    <div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-8 offset-lg-2 col-xl-6 offset-xl-3">
                        <div class="login-brand text-center">
                            <i class="fas fa-graduation-cap" style="font-size: 3rem; color: #6777ef;"></i>
                            <h4 class="mt-2">Sistem Input & Rekap Nilai</h4>
                        </div>

                        <div class="card card-primary">
                            <div class="card-header">
                                <h4>Register Akun Baru</h4>
                            </div>

                            <div class="card-body">
                                <p class="text-muted">Daftarkan akun Anda untuk mengakses sistem</p>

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

                                <form method="POST" action="{{ route('register') }}" class="needs-validation" novalidate="">
                                    @csrf
                                    
                                    <div class="row">
                                        <div class="form-group col-12">
                                            <label for="name">Nama Lengkap</label>
                                            <input id="name" type="text" 
                                                   class="form-control @error('name') is-invalid @enderror" 
                                                   name="name" 
                                                   value="{{ old('name') }}" 
                                                   required 
                                                   autofocus 
                                                   placeholder="Masukkan nama lengkap">
                                            @error('name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input id="email" type="email" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               name="email" 
                                               value="{{ old('email') }}" 
                                               required 
                                               placeholder="Masukkan email">
                                        @error('email')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="password">Password</label>
                                            <input id="password" type="password" 
                                                   class="form-control @error('password') is-invalid @enderror" 
                                                   name="password" 
                                                   required 
                                                   placeholder="Minimal 8 karakter">
                                            @error('password')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="password_confirmation">Konfirmasi Password</label>
                                            <input id="password_confirmation" type="password" 
                                                   class="form-control" 
                                                   name="password_confirmation" 
                                                   required 
                                                   placeholder="Ketik ulang password">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" name="agree" class="custom-control-input" id="agree" required>
                                            <label class="custom-control-label" for="agree">
                                                Saya setuju dengan syarat dan ketentuan
                                            </label>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary btn-lg btn-block">
                                            <i class="fas fa-user-plus"></i> Register
                                        </button>
                                    </div>
                                </form>

                                <div class="mt-3 text-center">
                                    <small class="text-muted">
                                        Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
                                    </small>
                                </div>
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