@extends('layouts.app')

@section('title', 'Data Absensi')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Absensi</h1>
        </div>

        <div class="section-body">
            <h2 class="section-title">Daftar Absensi Karyawan</h2>
            <p class="section-lead">
                Berikut adalah data absensi yang telah tercatat.
            </p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h4>Absensi</h4>
                    <div class="card-header-action">
                        <a href="{{ route('attendances.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Absensi
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Karyawan</th>
                                    <th>Tanggal</th>
                                    <th>Waktu Masuk</th>
                                    <th>Waktu Keluar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendances as $attendance)
                                    <tr>
                                        {{-- Pastikan relasi 'employee' ada --}}
                                        <td>{{ $attendance->employee ? $attendance->employee->nama_lengkap : 'Karyawan Tidak Ditemukan' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($attendance->tanggal)->format('d F Y') }}</td>
                                        <td>{{ $attendance->waktu_masuk ?? '-' }}</td>
                                        <td>{{ $attendance->waktu_keluar ?? '-' }}</td>
                                        <td>{{ ucfirst($attendance->status_absensi) }}</td>
                                        <td>
                                            <a href="{{ route('attendances.show', $attendance->id) }}" class="btn btn-info btn-sm">Detail</a>
                                            <a href="{{ route('attendances.edit', $attendance->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                            <form action="{{ route('attendances.destroy', $attendance->id) }}" method="POST"
                                                style="display:inline;" class="form-delete">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Tidak ada data absensi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{-- Link Paginasi --}}
                    <div class="float-right">
                        {{ $attendances->links() }}
                    </div>
                </div>
            </div>
            
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <!-- JS Libraies -->
    {{-- (Script SweetAlert untuk delete) --}}
    <script>
        $('.form-delete').on('submit', function(e) {
            e.preventDefault(); 
            var form = this; 
            swal({
                title: 'Apakah Anda Yakin?',
                text: 'Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    form.submit(); 
                }
            });
        });
    </script>
@endpush
