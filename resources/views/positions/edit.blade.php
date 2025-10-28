@extends('layouts.app')

@section('title', 'Edit Jabatan')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Form Edit Jabatan</h1>
        </div>

        <div class="section-body">
            <div class="card">
                <form action="{{ route('positions.update', $position->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-header">
                        <h4>Edit Data Jabatan</h4>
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
                            <label>Nama Jabatan</label>
                            <input type="text" name="nama_jabatan" value="{{ old('nama_jabatan', $position->nama_jabatan) }}" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Gaji Pokok</label>
                            <input type="number" name="gaji_pokok" value="{{ old('gaji_pokok', $position->gaji_pokok) }}" class="form-control" required step="1000" min="0">
                        </div>

                    </div>

                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('positions.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
