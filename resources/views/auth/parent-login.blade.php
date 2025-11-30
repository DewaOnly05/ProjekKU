<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Login Orang Tua - Sistem Nilai</title>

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
            color: #ffc107;
            font-weight: 700;
            margin-top: 10px;
        }
        .card-warning .card-header {
            background-color: #ffc107;
            color: #fff;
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
                            <i class="fas fa-user-friends" style="font-size: 3rem; color: #ffc107;"></i>
                            <h4 class="mt-2">Portal Orang Tua</h4>
                        </div>

                        <div class="card card-warning">
                            <div class="card-header">
                                <h4>Login Orang Tua</h4>
                            </div>

                            <div class="card-body">
                                <p class="text-muted">Silakan login dengan NISN siswa dan nama orang tua</p>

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

                                <form method="POST" action="{{ route('parent.login.submit') }}" class="needs-validation" novalidate="">
                                    @csrf
                                    <div class="form-group">
                                        <label for="nisn">NISN Siswa</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="fas fa-id-card"></i>
                                                </div>
                                            </div>
                                            <input id="nisn" type="text" class="form-control @error('nisn') is-invalid @enderror" 
                                                   name="nisn" value="{{ old('nisn') }}" tabindex="1" required autofocus 
                                                   placeholder="Masukkan NISN siswa">
                                            @error('nisn')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="nama_orangtua">Nama Orang Tua</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                            </div>
                                            <input id="nama_orangtua" type="text" class="form-control @error('nama_orangtua') is-invalid @enderror" 
                                                   name="nama_orangtua" value="{{ old('nama_orangtua') }}" tabindex="2" required 
                                                   placeholder="Nama Ayah atau Ibu">
                                            @error('nama_orangtua')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle"></i> Masukkan nama ayah atau ibu sesuai data yang terdaftar
                                        </small>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-warning btn-lg btn-block" tabindex="3">
                                            <i class="fas fa-sign-in-alt"></i> Login
                                        </button>
                                    </div>
                                </form>

                                <div class="text-center mt-4 mb-3">
                                    <div class="text-job text-muted">Login Lainnya</div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-block">
                                            <i class="fas fa-user-shield"></i> Login Admin/Guru
                                        </a>
                                    </div>
                                </div>

                                <div class="mt-4 text-center">
                                    <div class="alert alert-info">
                                        <small>
                                            <i class="fas fa-question-circle"></i> 
                                            <strong>Belum terdaftar?</strong><br>
                                            Silakan hubungi administrator sekolah untuk mendaftarkan akun Anda.
                                        </small>
                                    </div>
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