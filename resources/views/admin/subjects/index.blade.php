@extends('layouts.app')

@section('title', 'Kelola Mata Pelajaran')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Kelola Mata Pelajaran</h1>
                <div class="section-header-button">
                    <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Mata Pelajaran
                    </a>
                </div>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
                    <div class="breadcrumb-item">Mata Pelajaran</div>
                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Daftar Mata Pelajaran</h4>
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

                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode</th>
                                                <th>Nama Mata Pelajaran</th>
                                                <th>Guru Pengampu</th>
                                                <th>Kelas</th>
                                                <th>KKM</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($subjects as $index => $subject)
                                            <tr>
                                                <td>{{ $subjects->firstItem() + $index }}</td>
                                                <td><strong>{{ $subject->kode_mapel }}</strong></td>
                                                <td>{{ $subject->nama_mapel }}</td>
                                                <td>
                                                    @if($subject->teacher)
                                                        {{ $subject->teacher->name }}
                                                    @else
                                                        <span class="text-muted">Belum ditentukan</span>
                                                    @endif
                                                </td>
                                                <td>{{ $subject->kelas ?? '-' }}</td>
                                                <td><span class="badge badge-primary">{{ $subject->kkm }}</span></td>
                                                <td>
                                                    @if($subject->is_active)
                                                        <span class="badge badge-success">Aktif</span>
                                                    @else
                                                        <span class="badge badge-danger">Tidak Aktif</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.subjects.edit', $subject->id) }}" class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.subjects.delete', $subject->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus mata pelajaran ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="8" class="text-center">Tidak ada data mata pelajaran</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <div class="float-right">
                                    {{ $subjects->links() }}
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