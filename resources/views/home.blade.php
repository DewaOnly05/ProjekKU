@extends('layouts.app')

@section('title', 'Home')

@push('style')
    <!-- CSS Libraries -->
    <style>
        .welcome-card {
            background: linear-gradient(135deg, #6777ef 0%, #4e73df 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }
        .welcome-card h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .welcome-card p {
            font-size: 1.1rem;
            margin-bottom: 0;
            opacity: 0.9;
        }
        .quick-link-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            height: 100%;
        }
        .quick-link-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 25px rgba(0,0,0,0.15);
        }
        .quick-link-card i {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        .quick-link-card.admin i { color: #dc3545; }
        .quick-link-card.teacher i { color: #28a745; }
        .quick-link-card.parent i { color: #ffc107; }
    </style>
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Dashboard</h1>
        </div>

        <div class="section-body">
            <!-- Welcome Card -->
            <div class="welcome-card">
                <h2>Selamat Datang, {{ auth()->user()->name }}! 👋</h2>
                <p>
                    @if(auth()->user()->isAdmin())
                        Anda login sebagai <strong>Administrator</strong>. Kelola sistem dengan bijak.
                    @elseif(auth()->user()->isTeacher())
                        Anda login sebagai <strong>Guru</strong>. Semangat mengajar dan menginput nilai!
                    @elseif(auth()->user()->isParent())
                        Anda login sebagai <strong>Orang Tua</strong>. Pantau perkembangan anak Anda.
                    @else
                        Selamat datang di Sistem Input & Rekap Nilai.
                    @endif
                </p>
            </div>

            @if(session('status'))
                <div class="alert alert-success alert-dismissible show fade">
                    <div class="alert-body">
                        <button class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                        {{ session('status') }}
                    </div>
                </div>
            @endif

            <!-- Quick Links berdasarkan Role -->
            <div class="row">
                <div class="col-12">
                    <h4 class="mb-4">Menu Cepat</h4>
                </div>

                @if(auth()->user()->isAdmin())
                    <!-- Admin Quick Links -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <a href="{{ route('admin.users') }}" class="text-decoration-none">
                            <div class="card quick-link-card admin text-center p-4">
                                <i class="fas fa-users"></i>
                                <h5>Kelola User</h5>
                                <p class="text-muted mb-0">Admin, Guru, Orang Tua</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <a href="{{ route('admin.students') }}" class="text-decoration-none">
                            <div class="card quick-link-card admin text-center p-4">
                                <i class="fas fa-user-graduate"></i>
                                <h5>Kelola Siswa</h5>
                                <p class="text-muted mb-0">Data Siswa</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <a href="{{ route('admin.subjects') }}" class="text-decoration-none">
                            <div class="card quick-link-card admin text-center p-4">
                                <i class="fas fa-book"></i>
                                <h5>Mata Pelajaran</h5>
                                <p class="text-muted mb-0">Kelola Mapel</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <a href="{{ route('admin.academic-years') }}" class="text-decoration-none">
                            <div class="card quick-link-card admin text-center p-4">
                                <i class="fas fa-calendar-alt"></i>
                                <h5>Tahun Ajaran</h5>
                                <p class="text-muted mb-0">Kelola TA</p>
                            </div>
                        </a>
                    </div>

                @elseif(auth()->user()->isTeacher())
                    <!-- Teacher Quick Links -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <a href="{{ route('teacher.input-nilai') }}" class="text-decoration-none">
                            <div class="card quick-link-card teacher text-center p-4">
                                <i class="fas fa-edit"></i>
                                <h5>Input Nilai</h5>
                                <p class="text-muted mb-0">Input nilai siswa</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <a href="{{ route('teacher.rekap-nilai') }}" class="text-decoration-none">
                            <div class="card quick-link-card teacher text-center p-4">
                                <i class="fas fa-chart-bar"></i>
                                <h5>Rekap Nilai</h5>
                                <p class="text-muted mb-0">Lihat rekap nilai</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <a href="{{ route('teacher.subjects') }}" class="text-decoration-none">
                            <div class="card quick-link-card teacher text-center p-4">
                                <i class="fas fa-book-open"></i>
                                <h5>Mata Pelajaran</h5>
                                <p class="text-muted mb-0">Mapel yang diampu</p>
                            </div>
                        </a>
                    </div>

                @elseif(auth()->user()->isParent())
                    <!-- Parent Quick Links -->
                    <div class="col-lg-6 col-md-6 mb-4">
                        <a href="{{ route('parent.grades') }}" class="text-decoration-none">
                            <div class="card quick-link-card parent text-center p-4">
                                <i class="fas fa-chart-line"></i>
                                <h5>Lihat Nilai</h5>
                                <p class="text-muted mb-0">Nilai anak</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-6 col-md-6 mb-4">
                        <a href="{{ route('parent.progress') }}" class="text-decoration-none">
                            <div class="card quick-link-card parent text-center p-4">
                                <i class="fas fa-trophy"></i>
                                <h5>Perkembangan</h5>
                                <p class="text-muted mb-0">Akademik anak</p>
                            </div>
                        </a>
                    </div>

                @else
                    <!-- Default for users without role -->
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            Role Anda belum ditentukan. Silakan hubungi administrator.
                        </div>
                    </div>
                @endif
            </div>

            <!-- Info Card -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Informasi Sistem</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><i class="fas fa-info-circle"></i> Tentang Sistem</h6>
                                    <p class="text-muted">
                                        Sistem Input & Rekap Nilai adalah platform digital yang memudahkan manajemen nilai siswa. 
                                        Dibangun dengan Laravel 12 dan Stisla Template untuk performa optimal.
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6><i class="fas fa-question-circle"></i> Butuh Bantuan?</h6>
                                    <p class="text-muted">
                                        Jika mengalami kendala atau pertanyaan, silakan hubungi administrator sekolah 
                                        atau lihat dokumentasi sistem.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <!-- JS Libraies -->
@endpush