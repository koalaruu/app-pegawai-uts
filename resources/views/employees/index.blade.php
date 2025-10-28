@extends('layouts.app')

@section('title', 'Data Pegawai & Absensi')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Pegawai & Absensi Cepat</h1>
        </div>

        <div class="section-body">
            <h2 class="section-title">Daftar Pegawai</h2>
            <p class="section-lead">
                Klik "Clock In" atau "Clock Out" untuk mencatat absensi hari ini.
            </p>

            {{-- 1. NOTIFIKASI UNTUK HASIL AKSI (SUCCESS/ERROR) --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h4>Tabel Pegawai</h4>
                    <div class="card-header-action">
                        <a href="{{ route('employees.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Pegawai
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <th>Departemen</th>
                                    <th>Jabatan</th>
                                    <th>Status</th>
                                    <th>Absensi Hari Ini</th> {{-- 2. KOLOM BARU --}}
                                    <th>Aksi CRUD</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Pastikan $employees ada dari EmployeeController@index --}}
                                @if(isset($employees) && $employees->count() > 0)
                                    @foreach($employees as $employee)
                                        <tr>
                                            <td>{{ $employee->nama_lengkap }}</td>
                                            {{-- Gunakan relasi yang benar ('departemen' dan 'jabatan') --}}
                                            <td>{{ $employee->departemen ? $employee->departemen->nama_departemen : '-' }}</td>
                                            <td>{{ $employee->jabatan ? $employee->jabatan->nama_jabatan : '-' }}</td>
                                            <td>{{ $employee->status }}</td>
                                            
                                            {{-- 3. LOGIKA UNTUK TOMBOL ABSENSI --}}
                                            <td>
                                                @php
                                                    // Ambil data absen hari ini menggunakan helper dari Model
                                                    $todaysAttendance = $employee->getTodaysAttendance();
                                                @endphp

                                                @if ($todaysAttendance == null)
                                                    {{-- Belum ada record hari ini -> Tampilkan Clock In --}}
                                                    <form action="{{ route('attendances.clockIn') }}" method="POST" style="margin: 0;">
                                                        @csrf
                                                        <input type="hidden" name="karyawan_id" value="{{ $employee->id }}">
                                                        <button type="submit" class="btn btn-success btn-sm">
                                                            <i class="fas fa-sign-in-alt"></i> Clock In
                                                        </button>
                                                    </form>
                                                
                                                @elseif ($todaysAttendance->waktu_keluar == null)
                                                    {{-- Sudah Clock In, tapi belum Clock Out --}}
                                                    <form action="{{ route('attendances.clockOut', $todaysAttendance->id) }}" method="POST" style="margin: 0;">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <i class="fas fa-sign-out-alt"></i> Clock Out
                                                        </button>
                                                    </form>
                                                    <small class="text-muted d-block mt-1">Masuk: {{ $todaysAttendance->waktu_masuk }}</small>
                                                
                                                @else
                                                    {{-- Sudah Clock In dan Clock Out --}}
                                                    <span class="badge badge-success">Selesai</span>
                                                    <small class="text-muted d-block mt-1">Keluar: {{ $todaysAttendance->waktu_keluar }}</small>
                                                @endif
                                            </td>
                                            
                                            {{-- 4. Tombol Aksi CRUD yang lama --}}
                                            <td>
                                                <a href="{{ route('employees.show', $employee->id) }}" class="btn btn-info btn-sm">Detail</a>
                                                <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                                <form action="{{ route('employees.destroy', $employee->id) }}" method="POST"
                                                    style="display:inline;" class="form-delete">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" class="text-center">Data pegawai tidak ditemukan.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    {{-- Link Paginasi --}}
                    @if(isset($employees))
                        <div class="float-right">
                            {{ $employees->links() }}
                        </div>
                    @endif
                </div>
            </div>
            
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <!-- JS Libraies -->
    {{-- (Script SweetAlert untuk delete) --}}
    <script>
        $('.form-delete').on('submit', function(e) {
            e.preventDefault(); 
            var form = this; 
            swal({
                title: 'Apakah Anda Yakin?',
                text: 'Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    form.submit(); 
                }
            });
        });
    </script>
@endpush

