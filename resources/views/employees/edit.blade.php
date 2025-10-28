@extends('layouts.app')

@section('title', 'Edit Pegawai')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Form Edit Pegawai</h1>
        </div>

        <div class="section-body">
            
            {{-- (1) Form dibungkus dengan Card --}}
            <div class="card">
                <form action="{{ route('employees.update', $employee->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-header">
                        <h4>Edit Data Pegawai</h4>
                    </div>

                    {{-- (2) Isi form ditaruh di card-body --}}
                    <div class="card-body">

                        {{-- (3) Setiap <tr> ... </tr> diubah jadi <div class="form-group"> --}}
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $employee->nama_lengkap) }}" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email', $employee->email) }}" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Nomor Telepon</label>
                            <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $employee->nomor_telepon) }}" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $employee->tanggal_lahir) }}" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Alamat</label>
                            <input type="text" name="alamat" value="{{ old('alamat', $employee->alamat) }}" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', $employee->tanggal_masuk) }}" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            {{-- (4) Gunakan class "form-control" untuk select, bukan "form-select" --}}
                            <select name="status" class="form-control">
                                <option value="aktif" {{ old('status', $employee->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status', $employee->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>

                    </div>

                    {{-- (5) Tombol ditaruh di card-footer agar rapi --}}
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>

        </div>
    </section>
</div>
@endsection