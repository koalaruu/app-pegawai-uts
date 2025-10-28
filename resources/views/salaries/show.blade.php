@extends('layouts.app')

@section('title', 'Detail Gaji')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Detail Gaji Karyawan</h1>
        </div>

        <div class="section-body">
            <div class="card">
                <div class="card-header">
                    <h4>Data Lengkap Gaji</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Nama Karyawan</th>
                            <td>{{ $salary->employee->nama_lengkap ?? 'Karyawan Dihapus' }}</td>
                        </tr>
                        <tr>
                            <th>Bulan (Tahun-Bulan)</th>
                            <td>{{ $salary->bulan }}</td>
                        </tr>
                        <tr>
                            <th>Gaji Pokok</th>
                            <td>Rp {{ number_format($salary->gaji_pokok, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Tunjangan</th>
                            <td>Rp {{ number_format($salary->tunjangan, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Potongan</th>
                            <td>Rp {{ number_format($salary->potongan, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Total Gaji (Net)</th>
                            <td><strong>Rp {{ number_format($salary->total_gaji, 2, ',', '.') }}</strong></td>
                        </tr>
                        <tr>
                            <th>Data Dibuat Pada</th>
                            <td>{{ $salary->created_at->format('d F Y H:i:s') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer bg-whitesmoke">
                    <a href="{{ route('salaries.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
