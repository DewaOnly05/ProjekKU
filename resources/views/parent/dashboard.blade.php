@extends('layouts.app')

@section('title', 'Dashboard Orang Tua')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Dashboard Orang Tua</h1>
            </div>

            <div class="section-body">
                <!-- Info Siswa -->
                <div class="row">
                    <div class="col-12">
                        <div class="card card-primary">
                            <div class="card-body">
                                <h4>Informasi Siswa</h4>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="150"><strong>NISN</strong></td>
                                        <td>: {{ $student->nisn }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Nama Lengkap</strong></td>
                                        <td>: {{ $student->nama_lengkap }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Kelas</strong></td>
                                        <td>: {{ $student->kelas }} {{ $student->jurusan }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tahun Ajaran</strong></td>
                                        <td>: {{ $tahun_ajaran_aktif ? $tahun_ajaran_aktif->full_name : '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Nilai Terbaru -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Nilai Terbaru</h4>
                                <div class="card-header-action">
                                    <a href="{{ route('parent.grades') }}" class="btn btn-primary">Lihat Semua</a>
                                </div>
                            </div>
                            <div class="card-body">
                                @if($recent_grades->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Tanggal</th>
                                                    <th>Mata Pelajaran</th>
                                                    <th>Jenis Nilai</th>
                                                    <th>Nilai</th>
                                                    <th>Predikat</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($recent_grades as $grade)
                                                <tr>
                                                    <td>{{ $grade->tanggal_input->format('d M Y') }}</td>
                                                    <td>{{ $grade->subject->nama_mapel }}</td>
                                                    <td><span class="badge badge-info">{{ ucfirst($grade->jenis_nilai) }}</span></td>
                                                    <td><strong>{{ number_format($grade->nilai, 2) }}</strong></td>
                                                    <td><span class="badge badge-primary">{{ $grade->predikat }}</span></td>
                                                    <td>
                                                        @if($grade->tuntas)
                                                            <span class="badge badge-success">Tuntas</span>
                                                        @else
                                                            <span class="badge badge-danger">Belum Tuntas</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="alert alert-info">
                                        Belum ada nilai yang diinput oleh guru.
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
                                    <div class="col-md-6 mb-3">
                                        <a href="{{ route('parent.grades') }}" class="btn btn-primary btn-block btn-lg">
                                            <i class="fas fa-chart-line"></i> Lihat Semua Nilai
                                        </a>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <a href="{{ route('parent.progress') }}" class="btn btn-success btn-block btn-lg">
                                            <i class="fas fa-trophy"></i> Perkembangan Akademik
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