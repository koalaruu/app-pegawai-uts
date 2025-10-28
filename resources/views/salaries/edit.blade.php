@extends('layouts.app')

@section('title', 'Edit Data Gaji')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Form Edit Gaji</h1>
        </div>

        <div class="section-body">
            <div class="card">
                <form action="{{ route('salaries.update', $salary->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-header">
                        <h4>Edit Data Gaji</h4>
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
                            <label>Karyawan</label>
                            <select name="karyawan_id" class="form-control" required>
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach($employees as $employee)
                                    {{-- Pilih karyawan yang sesuai dengan data lama --}}
                                    <option value="{{ $employee->id }}" {{ old('karyawan_id', $salary->karyawan_id) == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->nama_lengkap }} ({{ $employee->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Bulan (Tahun-Bulan)</label>
                            <input type="month" name="bulan" value="{{ old('bulan', $salary->bulan) }}" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Gaji Pokok (Rp)</label>
                            <input type="number" name="gaji_pokok" value="{{ old('gaji_pokok', $salary->gaji_pokok) }}" class="form-control" required min="0" step="1000">
                        </div>

                        <div class="form-group">
                            <label>Tunjangan (Rp)</label>
                            <input type="number" name="tunjangan" value="{{ old('tunjangan', $salary->tunjangan) }}" class="form-control" min="0" step="100">
                        </div>

                        <div class="form-group">
                            <label>Potongan (Rp)</label>
                            <input type="number" name="potongan" value="{{ old('potongan', $salary->potongan) }}" class="form-control" min="0" step="100">
                        </div>

                    </div>

                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('salaries.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
