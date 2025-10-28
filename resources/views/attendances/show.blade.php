@extends('layouts.app')

@section('title', 'Detail Absensi')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Detail Absensi</h1>
        </div>

        <div class="section-body">
            <div class="card">
                <div class="card-header">
                    <h4>Detail Absensi Karyawan</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Nama Karyawan</th>
                            <td>{{ $attendance->employee ? $attendance->employee->nama_lengkap : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>{{ \Carbon\Carbon::parse($attendance->tanggal)->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Waktu Masuk</th>
                            <td>{{ $attendance->waktu_masuk ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Waktu Keluar</th>
                            <td>{{ $attendance->waktu_keluar ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Status Absensi</th>
                            <td>{{ ucfirst($attendance->status_absensi) }}</td>
                        </tr>
                        <tr>
                            <th>Dicatat Pada</th>
                            <td>{{ $attendance->created_at->format('d F Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Diperbarui Pada</th>
                            <td>{{ $attendance->updated_at->format('d F Y H:i:s') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer bg-whitesmoke">
                    <a href="{{ route('attendances.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <!-- Page Specific JS File -->
@endpush
