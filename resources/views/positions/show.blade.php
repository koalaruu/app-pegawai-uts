@extends('layouts.app')

@section('title', 'Detail Jabatan')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Detail Jabatan</h1>
        </div>

        <div class="section-body">
            <div class="card">
                <div class="card-header">
                    <h4>Data Lengkap</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Nama Jabatan</th>
                            <td>{{ $position->nama_jabatan }}</td>
                        </tr>
                        <tr>
                            <th>Gaji Pokok</th>
                            <td>Rp {{ number_format($position->gaji_pokok, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Dibuat Pada</th>
                            <td>{{ $position->created_at->format('d F Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Diperbarui Pada</th>
                            <td>{{ $position->updated_at->format('d F Y H:i:s') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer bg-whitesmoke">
                    <a href="{{ route('positions.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
