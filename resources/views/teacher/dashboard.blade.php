@extends('layouts.app')

@section('title', 'Dashboard Guru')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Dashboard Guru</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active">Dashboard</div>
                </div>
            </div>

            <div class="section-body">
                <!-- Welcome Card -->
                <div class="row">
                    <div class="col-12">
                        <div class="card card-primary">
                            <div class="card-body">
                                <h4>Selamat Datang, {{ auth()->user()->name }}!</h4>
                                <p class="mb-0">Tahun Ajaran: <strong>{{ $tahun_ajaran_aktif ? $tahun_ajaran_aktif->full_name : '-' }}</strong></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistik -->
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-primary">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Mata Pelajaran Diampu</h4>
                                </div>
                                <div class="card-body">
                                    {{ $total_mapel }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Total Nilai Diinput</h4>
                                </div>
                                <div class="card-body">
                                    {{ $total_nilai_input }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mata Pelajaran yang Diampu -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Mata Pelajaran yang Diampu</h4>
                            </div>
                            <div class="card-body">
                                @if($mapel_diampu->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Kode</th>
                                                    <th>Nama Mata Pelajaran</th>
                                                    <th>Kelas</th>
                                                    <th>KKM</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($mapel_diampu as $mapel)
                                                <tr>
                                                    <td>{{ $mapel->kode_mapel }}</td>
                                                    <td>{{ $mapel->nama_mapel }}</td>
                                                    <td>{{ $mapel->kelas }}</td>
                                                    <td>{{ $mapel->kkm }}</td>
                                                    <td>
                                                        @if($mapel->is_active)
                                                            <span class="badge badge-success">Aktif</span>
                                                        @else
                                                            <span class="badge badge-danger">Tidak Aktif</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="alert alert-info">
                                        Belum ada mata pelajaran yang diampu. Hubungi admin untuk menambahkan.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Menu Cepat</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <a href="{{ route('teacher.input-nilai') }}" class="btn btn-primary btn-block btn-lg">
                                            <i class="fas fa-edit"></i> Input Nilai
                                        </a>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <a href="{{ route('teacher.rekap-nilai') }}" class="btn btn-success btn-block btn-lg">
                                            <i class="fas fa-chart-bar"></i> Rekap Nilai
                                        </a>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <a href="{{ route('teacher.subjects') }}" class="btn btn-info btn-block btn-lg">
                                            <i class="fas fa-book"></i> Mata Pelajaran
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