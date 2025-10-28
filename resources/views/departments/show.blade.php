@extends('layouts.app')

@section('title', 'Detail Departemen')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Detail Departemen</h1>
        </div>

        <div class="section-body">
            <div class="card">
                <div class="card-header">
                    <h4>Data Lengkap</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Nama Departemen</th>
                            <td>{{ $department->nama_departemen }}</td>
                        </tr>
                        <tr>
                            <th>Dibuat Pada</th>
                            <td>{{ $department->created_at->format('d F Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Diperbarui Pada</th>
                            <td>{{ $department->updated_at->format('d F Y H:i:s') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer bg-whitesmoke">
                    <a href="{{ route('departments.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
