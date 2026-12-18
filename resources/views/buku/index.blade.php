@extends('adminlte::page')

@section('title', 'Data Buku')

@section('content_header')
    <h1>Data Buku Perpustakaan</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <a href="{{ route('buku.create') }}" class="btn btn-primary mb-3">
        <i class="bi bi-plus-lg"></i> Tambah Buku
    </a>

    <div class="card">
        <div class="card-body table-responsive">
            <table id="tabelBuku" class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>Kode Buku</th>
                        <th>Cover</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Tahun Terbit</th>
                        <th>Kategori</th>
                        <th width="140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($buku as $item)
                        <tr>
                            <td>{{ $item->kd_buku }}</td>
                            <td class="text-center">
                                @if($item->cover)
                                    <img src="{{ asset('storage/' . $item->cover) }}"
                                         alt="{{ $item->judul_buku }}"
                                         width="55"
                                         class="img-thumbnail">
                                @else
                                    <span class="text-muted small">Belum ada</span>
                                @endif
                            </td>
                            <td>{{ $item->judul_buku }}</td>
                            <td>{{ $item->penulis ?? '-' }}</td>
                            <td>{{ $item->tahun_terbit }}</td>
                            <td>{{ $item->nama_kategori }}</td>
                            <td>
                                <a href="{{ route('buku.edit', $item->kd_buku) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('buku.destroy', $item->kd_buku) }}"
                                      method="POST"
                                      class="d-inline form-hapus"
                                      data-judul="{{ $item->judul_buku }}">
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
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.bootstrap5.min.css">
@stop

@section('js')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(function () {
            $('#tabelBuku').DataTable({
                columnDefs: [
                    { orderable: false, searchable: false, targets: [1, 6] }
                ]
            });
        });

        document.addEventListener('submit', function (e) {
            const form = e.target.closest('.form-hapus');
            if (!form) return;

            e.preventDefault();
            const judul = form.dataset.judul || 'buku ini';

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: `Data buku "${judul}" yang dihapus tidak bisa dikembalikan.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    </script>
@stop