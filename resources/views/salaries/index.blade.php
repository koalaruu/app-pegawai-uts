@extends('layouts.app')

@section('title', 'Data Gaji')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Data Gaji</h1>
            </div>

            <div class="section-body">
                <h2 class="section-title">Daftar Gaji Karyawan</h2>
                <p class="section-lead">
                    Berikut adalah data gaji karyawan per bulan.
                </p>

                <div class="card">
                    <div class="card-header">
                        <h4>Tabel Gaji</h4>
                        <div class="card-header-action">
                            <a href="{{ route('salaries.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Tambah Data Gaji
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Nama Karyawan</th>
                                        <th>Bulan (Tahun-Bln)</th>
                                        <th>Gaji Pokok</th>
                                        <th>Total Gaji (Net)</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($salaries as $salary)
                                        <tr>
                                            {{-- Gunakan relasi 'employee' --}}
                                            <td>{{ $salary->employee->nama_lengkap ?? 'Karyawan Dihapus' }}</td>
                                            <td>{{ $salary->bulan }}</td>
                                            <td>Rp {{ number_format($salary->gaji_pokok, 2, ',', '.') }}</td>
                                            <td><strong>Rp {{ number_format($salary->total_gaji, 2, ',', '.') }}</strong></td>
                                            <td>
                                                <a href="{{ route('salaries.show', $salary->id) }}" class="btn btn-info btn-sm">Detail</a>
                                                <a href="{{ route('salaries.edit', $salary->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                                
                                                <form action="{{ route('salaries.destroy', $salary->id) }}" method="POST"
                                                    style="display:inline;" class="form-delete">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $salaries->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <!-- Page Specific JS File -->
    <script>
        // Script SweetAlert untuk konfirmasi hapus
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
