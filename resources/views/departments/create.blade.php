@extends('layouts.app')

@section('title', 'Tambah Departemen')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Form Tambah Departemen</h1>
        </div>

        <div class="section-body">
            <div class="card">
                <form action="{{ route('departments.store') }}" method="POST">
                    @csrf
                    
                    <div class="card-header">
                        <h4>Data Departemen Baru</h4>
                    </div>

                    <div class="card-body">
                        {{-- Tampilkan error validasi --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Whoops!</strong> Ada masalah dengan input Anda.<br><br>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-group">
                            <label>Nama Departemen</label>
                            <input type="text" name="nama_departemen" value="{{ old('nama_departemen') }}" class="form-control" required>
                        </div>

                    </div>

                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('departments.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
