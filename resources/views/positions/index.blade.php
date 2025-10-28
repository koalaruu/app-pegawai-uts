@extends('layouts.app')

@section('title', 'Data Jabatan')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Data Jabatan</h1>
            </div>

            <div class="section-body">
                <h2 class="section-title">Daftar Jabatan</h2>
                <p class="section-lead">
                    Berikut adalah data semua jabatan yang terdaftar.
                </p>

                <div class="card">
                    <div class="card-header">
                        <h4>Tabel Jabatan</h4>
                        <div class="card-header-action">
                            <a href="{{ route('positions.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Tambah Jabatan
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        {{-- Tampilkan pesan sukses --}}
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
                                        <th>Nama Jabatan</th>
                                        <th>Gaji Pokok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($positions as $position)
                                        <tr>
                                            <td>{{ $position->nama_jabatan }}</td>
                                            {{-- Format gaji pokok sebagai mata uang --}}
                                            <td>Rp {{ number_format($position->gaji_pokok, 2, ',', '.') }}</td>
                                            <td>
                                                <a href="{{ route('positions.show', $position->id) }}" class="btn btn-info btn-sm">Detail</a>
                                                <a href="{{ route('positions.edit', $position->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                                
                                                <form action="{{ route('positions.destroy', $position->id) }}" method="POST"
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
                        {{-- Link Paginasi --}}
                        <div class="mt-3">
                            {{ $positions->links() }}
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
