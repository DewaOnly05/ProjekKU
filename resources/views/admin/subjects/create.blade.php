@extends('layouts.app')

@section('title', 'Tambah Mata Pelajaran')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Tambah Mata Pelajaran</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="{{ route('admin.subjects') }}">Mata Pelajaran</a></div>
                    <div class="breadcrumb-item">Tambah</div>
                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Form Tambah Mata Pelajaran</h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.subjects.store') }}" method="POST">
                                    @csrf
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="kode_mapel">Kode Mata Pelajaran <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control @error('kode_mapel') is-invalid @enderror" 
                                                       id="kode_mapel" name="kode_mapel" value="{{ old('kode_mapel') }}" 
                                                       placeholder="Contoh: MTK01" required>
                                                @error('kode_mapel')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="nama_mapel">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control @error('nama_mapel') is-invalid @enderror" 
                                                       id="nama_mapel" name="nama_mapel" value="{{ old('nama_mapel') }}" 
                                                       placeholder="Contoh: Matematika" required>
                                                @error('nama_mapel')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="teacher_id">Guru Pengampu</label>
                                                <select class="form-control @error('teacher_id') is-invalid @enderror" 
                                                        id="teacher_id" name="teacher_id">
                                                    <option value="">-- Pilih Guru --</option>
                                                    @foreach($teachers as $teacher)
                                                        <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                                            {{ $teacher->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('teacher_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="kkm">KKM (Kriteria Ketuntasan Minimal) <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control @error('kkm') is-invalid @enderror" 
                                                       id="kkm" name="kkm" value="{{ old('kkm', 75) }}" 
                                                       min="0" max="100" required>
                                                @error('kkm')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="kelas">Kelas</label>
                                                <input type="text" class="form-control @error('kelas') is-invalid @enderror" 
                                                       id="kelas" name="kelas" value="{{ old('kelas') }}" 
                                                       placeholder="Contoh: X, XI, XII">
                                                @error('kelas')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="jurusan">Jurusan</label>
                                                <input type="text" class="form-control @error('jurusan') is-invalid @enderror" 
                                                       id="jurusan" name="jurusan" value="{{ old('jurusan') }}" 
                                                       placeholder="Contoh: IPA, IPS">
                                                @error('jurusan')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="deskripsi">Deskripsi</label>
                                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                                  id="deskripsi" name="deskripsi" rows="3" 
                                                  placeholder="Deskripsi mata pelajaran (opsional)">{{ old('deskripsi') }}</textarea>
                                        @error('deskripsi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="is_active" 
                                                   name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="is_active">Mata Pelajaran Aktif</label>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Simpan
                                        </button>
                                        <a href="{{ route('admin.subjects') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </a>
                                    </div>
                                </form>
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