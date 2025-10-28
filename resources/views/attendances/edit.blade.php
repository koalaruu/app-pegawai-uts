@extends('layouts.app')

@section('title', 'Edit Absensi')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Form Edit Absensi</h1>
        </div>

        <div class="section-body">
            <h2 class="section-title">Edit Data Absensi</h2>
            <p class="section-lead">
                Silakan perbarui data absensi di bawah ini.
            </p>

            <div class="card">
                {{-- Arahkan ke route 'update' dengan method 'PUT' --}}
                <form action="{{ route('attendances.update', $attendance->id) }}" method="POST">
                    @csrf
                    @method('PUT') 
                    
                    <div class="card-header">
                        <h4>Edit Data Absensi</h4>
                    </div>
                    <div class="card-body">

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
                            <label for="karyawan_id">Karyawan</label>
                            <select id="karyawan_id" name="karyawan_id" class="form-control" required>
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach($employees as $employee)
                                    {{-- Gunakan old() atau data dari $attendance --}}
                                    <option value="{{ $employee->id }}" {{ old('karyawan_id', $attendance->karyawan_id) == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->nama_lengkap }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="tanggal">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" class="form-control" value="{{ old('tanggal', $attendance->tanggal) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="waktu_masuk">Waktu Masuk (HH:MM)</label>
                            <input type="time" id="waktu_masuk" name="waktu_masuk" class="form-control" value="{{ old('waktu_masuk', $attendance->waktu_masuk) }}">
                        </div>

                        <div class="form-group">
                            <label for="waktu_keluar">Waktu Keluar (HH:MM)</label>
                            <input type="time" id="waktu_keluar" name="waktu_keluar" class="form-control" value="{{ old('waktu_keluar', $attendance->waktu_keluar) }}">
                        </div>

                        <div class="form-group">
                            <label for="status_absensi">Status Absensi</label>
                            <select id="status_absensi" name="status_absensi" class="form-control" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="hadir" {{ old('status_absensi', $attendance->status_absensi) == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="izin" {{ old('status_absensi', $attendance->status_absensi) == 'izin' ? 'selected' : '' }}>Izin</option>
                                <option value="sakit" {{ old('status_absensi', $attendance->status_absensi) == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                <option value="alpha" {{ old('status_absensi', $attendance->status_absensi) == 'alpha' ? 'selected' : '' }}>Alpha</option>
                            </select>
                        </div>

                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('attendances.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <!-- JS Libraies -->
@endpush
