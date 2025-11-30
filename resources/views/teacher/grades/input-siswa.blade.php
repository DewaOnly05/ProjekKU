@extends('layouts.app')

@section('title', 'Input Nilai Siswa')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Input Nilai Siswa</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="{{ route('teacher.input-nilai') }}">Input Nilai</a></div>
                    <div class="breadcrumb-item">Input Nilai Siswa</div>
                </div>
            </div>

            <div class="section-body">
                <!-- Info Mata Pelajaran -->
                <div class="row">
                    <div class="col-12">
                        <div class="card card-primary">
                            <div class="card-body">
                                <h5>{{ $subject->nama_mapel }}</h5>
                                <p class="mb-0">
                                    <strong>Kode:</strong> {{ $subject->kode_mapel }} | 
                                    <strong>KKM:</strong> {{ $subject->kkm }} |
                                    <strong>Tahun Ajaran:</strong> {{ $tahunAjaranAktif->full_name }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Input Nilai -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Daftar Siswa Kelas {{ request('kelas') }}</h4>
                            </div>
                            <div class="card-body">
                                @if($students->count() > 0)
                                    <form action="{{ route('teacher.nilai.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="subject_id" value="{{ $subject->id }}">
                                        <input type="hidden" name="academic_year_id" value="{{ $tahunAjaranAktif->id }}">

                                        <div class="form-group">
                                            <label for="jenis_nilai">Jenis Nilai <span class="text-danger">*</span></label>
                                            <select class="form-control @error('jenis_nilai') is-invalid @enderror" 
                                                    id="jenis_nilai" name="jenis_nilai" required>
                                                <option value="">-- Pilih Jenis Nilai --</option>
                                                <option value="harian">Harian</option>
                                                <option value="tugas">Tugas</option>
                                                <option value="quiz">Quiz</option>
                                                <option value="uts">UTS</option>
                                                <option value="uas">UAS</option>
                                                <option value="praktik">Praktik</option>
                                                <option value="projek">Projek</option>
                                            </select>
                                            @error('jenis_nilai')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th width="50">No</th>
                                                        <th>NISN</th>
                                                        <th>Nama Siswa</th>
                                                        <th width="150">Nilai (0-100)</th>
                                                        <th width="200">Keterangan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($students as $index => $student)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $student->nisn }}</td>
                                                        <td>{{ $student->nama_lengkap }}</td>
                                                        <td>
                                                            <input type="hidden" name="grades[{{ $index }}][student_id]" value="{{ $student->id }}">
                                                            <input type="number" 
                                                                   class="form-control" 
                                                                   name="grades[{{ $index }}][nilai]" 
                                                                   min="0" max="100" 
                                                                   step="0.01"
                                                                   placeholder="0-100">
                                                        </td>
                                                        <td>
                                                            <input type="text" 
                                                                   class="form-control" 
                                                                   name="grades[{{ $index }}][keterangan]" 
                                                                   placeholder="Opsional">
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i> 
                                            Kosongkan kolom nilai jika siswa tidak mengikuti penilaian. 
                                            Nilai yang sudah diinput akan di-update jika Anda input ulang.
                                        </div>

                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="fas fa-save"></i> Simpan Nilai
                                            </button>
                                            <a href="{{ route('teacher.input-nilai') }}" class="btn btn-secondary btn-lg">
                                                <i class="fas fa-arrow-left"></i> Kembali
                                            </a>
                                        </div>
                                    </form>
                                @else
                                    <div class="alert alert-warning">
                                        Tidak ada siswa di kelas ini.
                                    </div>
                                    <a href="{{ route('teacher.input-nilai') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                @endif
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