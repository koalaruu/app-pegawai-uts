@extends('layouts.app')  {{-- 1. Memakai layout utama Stisla --}}

@section('title', 'Detail Pegawai') {{-- Judul untuk tab browser --}}

@push('style')
    @endpush

@section('content') {{-- 2. Mulai mengisi bagian konten --}}
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Detail Pegawai</h1> {{-- Judul di dalam halaman --}}
        </div>

        <div class="section-body">
            <div class="card">
                <div class="card-header">
                    <h4>Data Lengkap Pegawai</h4>
                </div>
                <div class="card-body">
                    {{-- Ini adalah tabel detail pegawai Anda --}}
                    <table class="table table-bordered">
                        <tr>
                            <th>Nama Lengkap</th>
                            <td>{{ $employee->nama_lengkap }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $employee->email }}</td>
                        </tr>
                        <tr>
                            <th>Nomor Telepon</th>
                            <td>{{ $employee->nomor_telepon }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Lahir</th>
                            <td>{{ \Carbon\Carbon::parse($employee->tanggal_lahir)->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $employee->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Masuk</th>
                            <td>{{ \Carbon\Carbon::parse($employee->tanggal_masuk)->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>{{ $employee->status }}</td>
                        </tr>
                        <tr>
                            <th>Departemen</th>
                            <td>{{ $employee->departemen->nama_departemen }}</td>
                        </tr>
                        <tr>
                            <th>Jabatan</th>
                            <td>{{ $employee->jabatan->nama_jabatan }}</td>
                        </tr>
                        <tr>
                            <th>Gaji Pokok</th>
                            <td>Rp {{ number_format($employee->jabatan->gaji_pokok, 2, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer bg-whitesmoke">
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection {{-- 3. Selesai mengisi bagian konten --}}

@push('scripts')
    @endpush