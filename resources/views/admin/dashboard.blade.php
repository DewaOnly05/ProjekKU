@extends('layouts.app')

@section('title', 'Dashboard Admin')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Dashboard Admin</h1>
            </div>

            <div class="section-body">
                <!-- Statistik Cards -->
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-primary">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Total Siswa</h4>
                                </div>
                                <div class="card-body">
                                    {{ $total_siswa }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-success">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Total Guru</h4>
                                </div>
                                <div class="card-body">
                                    {{ $total_guru }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-warning">
                                <i class="fas fa-user-friends"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Total Orang Tua</h4>
                                </div>
                                <div class="card-body">
                                    {{ $total_orangtua }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-info">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Mata Pelajaran</h4>
                                </div>
                                <div class="card-body">
                                    {{ $total_mapel }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tahun Ajaran Aktif -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Tahun Ajaran Aktif</h4>
                            </div>
                            <div class="card-body">
                                @if($tahun_ajaran_aktif)
                                    <div class="alert alert-success">
                                        <strong>{{ $tahun_ajaran_aktif->full_name }}</strong><br>
                                        Periode: {{ $tahun_ajaran_aktif->tanggal_mulai->format('d M Y') }} - {{ $tahun_ajaran_aktif->tanggal_selesai->format('d M Y') }}
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        Belum ada tahun ajaran aktif. <a href="{{ route('admin.academic-years') }}">Kelola Tahun Ajaran</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Menu Cepat</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <a href="{{ route('admin.users') }}" class="btn btn-primary btn-block btn-lg">
                                            <i class="fas fa-users"></i> Kelola User
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="{{ route('admin.students') }}" class="btn btn-success btn-block btn-lg">
                                            <i class="fas fa-user-graduate"></i> Kelola Siswa
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="{{ route('admin.subjects') }}" class="btn btn-info btn-block btn-lg">
                                            <i class="fas fa-book"></i> Kelola Mapel
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="{{ route('admin.academic-years') }}" class="btn btn-warning btn-block btn-lg">
                                            <i class="fas fa-calendar"></i> Tahun Ajaran
                                        </a>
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

    <!-- Page Specific JS File -->
@endpush