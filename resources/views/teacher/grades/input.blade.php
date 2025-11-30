@extends('layouts.app')

@section('title', 'Input Nilai')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Input Nilai</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></div>
                    <div class="breadcrumb-item">Input Nilai</div>
                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Pilih Mata Pelajaran dan Kelas</h4>
                            </div>
                            <div class="card-body">
                                @if(session('success'))
                                    <div class="alert alert-success alert-dismissible show fade">
                                        <div class="alert-body">
                                            <button class="close" data-dismiss="alert">
                                                <span>&times;</span>
                                            </button>
                                            {{ session('success') }}
                                        </div>
                                    </div>
                                @endif

                                <form action="{{ route('teacher.input-nilai.siswa') }}" method="POST">
                                    @csrf
                                    
                                    <div class="form-group">
                                        <label for="subject_id">Mata Pelajaran <span class="text-danger">*</span></label>
                                        <select class="form-control @error('subject_id') is-invalid @enderror" 
                                                id="subject_id" name="subject_id" required>
                                            <option value="">-- Pilih Mata Pelajaran --</option>
                                            @foreach($subjects as $subject)
                                                <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                                    {{ $subject->kode_mapel }} - {{ $subject->nama_mapel }} (Kelas {{ $subject->kelas }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('subject_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="kelas">Kelas <span class="text-danger">*</span></label>
                                        <select class="form-control @error('kelas') is-invalid @enderror" 
                                                id="kelas" name="kelas" required>
                                            <option value="">-- Pilih Kelas --</option>
                                            <option value="X" {{ old('kelas') == 'X' ? 'selected' : '' }}>X</option>
                                            <option value="XI" {{ old('kelas') == 'XI' ? 'selected' : '' }}>XI</option>
                                            <option value="XII" {{ old('kelas') == 'XII' ? 'selected' : '' }}>XII</option>
                                        </select>
                                        @error('kelas')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> Tampilkan Siswa
                                        </button>
                                        <a href="{{ route('teacher.dashboard') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Mata Pelajaran yang Diampu -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Mata Pelajaran yang Anda Ampu</h4>
                            </div>
                            <div class="card-body">
                                @if($subjects->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Kode</th>
                                                    <th>Nama Mata Pelajaran</th>
                                                    <th>Kelas</th>
                                                    <th>KKM</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($subjects as $subject)
                                                <tr>
                                                    <td>{{ $subject->kode_mapel }}</td>
                                                    <td>{{ $subject->nama_mapel }}</td>
                                                    <td>{{ $subject->kelas }}</td>
                                                    <td>{{ $subject->kkm }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        Anda belum mengampu mata pelajaran apapun. Silakan hubungi admin.
                                    </div>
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