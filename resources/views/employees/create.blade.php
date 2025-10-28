@extends('layouts.app')

@section('title', 'Tambah Pegawai')

@push('style')
    <!-- Tambahkan CSS tambahan jika perlu -->
@endpush

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Form Pegawai</h1>
        </div>

        <div class="section-body">
            <h2 class="section-title">Tambah Data Pegawai</h2>
            <p class="section-lead">
                Silakan isi data pegawai di bawah ini.
            </p>

            {{-- 1. Bungkus form dengan Card agar rapi --}}
            <div class="card">
                <form action="{{ route('employees.store') }}" method="POST">
                    @csrf
                    <div class="card-header">
                        <h4>Data Pegawai Baru</h4>
                    </div>
                    <div class="card-body">

                        {{-- 2. Blok untuk menampilkan error validasi --}}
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
                            <label for="nama_lengkap">Nama Lengkap</label>
                            {{-- 3. Tambahkan 'value' dengan helper 'old()' --}}
                            <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}">
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>

                        <div class="form-group">
                            <label for="nomor_telepon">Nomor Telepon</label>
                            <input type="text" id="nomor_telepon" name="nomor_telepon" class="form-control" value="{{ old('nomor_telepon') }}">
                        </div>

                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}">
                        </div>

                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea id="alamat" name="alamat" class="form-control">{{ old('alamat') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="tanggal_masuk">Tanggal Masuk</label>
                            <input type="date" id="tanggal_masuk" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk') }}">
                        </div>

                        {{-- 4. Tambahkan Dropdown Departemen --}}
                        <div class="form-group">
                            <label for="departemen_id">Departemen</label>
                            <select id="departemen_id" name="departemen_id" class="form-control" required>
                                <option value="">-- Pilih Departemen --</option>
                                {{-- Variabel $departments ini dikirim dari EmployeeController@create --}}
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{ old('departemen_id') == $department->id ? 'selected' : '' }}>
                                        {{ $department->nama_departemen }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- 5. Tambahkan Dropdown Jabatan --}}
                        <div class="form-group">
                            <label for="jabatan_id">Jabatan</label>
                            <select id="jabatan_id" name="jabatan_id" class="form-control" required>
                                <option value="">-- Pilih Jabatan --</option>
                                {{-- Variabel $positions ini dikirim dari EmployeeController@create --}}
                                @foreach($positions as $position)
                                    <option value="{{ $position->id }}" {{ old('jabatan_id') == $position->id ? 'selected' : '' }}>
                                        {{ $position->nama_jabatan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>

                    </div>
                    
                    {{-- 6. Pindahkan tombol ke card-footer untuk layout yang benar --}}
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <!-- Tambahkan JS tambahan jika perlu -->
@endpush

