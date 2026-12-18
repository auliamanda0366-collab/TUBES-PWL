@extends('adminlte::page')

@section('title', 'Edit Buku')

@section('content_header')
    <h1>Edit Data Buku</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('buku.update', $buku->kd_buku) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="kd_buku" class="form-label">Kode Buku</label>
                    <input type="text" name="kd_buku" id="kd_buku" class="form-control" value="{{ $buku->kd_buku }}" readonly>
                </div>

                <div class="mb-3">
                    <label for="judul_buku" class="form-label">Judul Buku</label>
                    <input type="text" name="judul_buku" id="judul_buku" class="form-control" value="{{ old('judul_buku', $buku->judul_buku) }}" required>
                </div>

                <div class="mb-3">
                    <label for="penulis" class="form-label">Penulis</label>
                    <input type="text" name="penulis" id="penulis" class="form-control" value="{{ old('penulis', $buku->penulis) }}" placeholder="Masukkan nama penulis" required>
                </div>

                <div class="mb-3">
                    <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" id="tahun_terbit" class="form-control" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required>
                </div>

                <div class="mb-3">
                    <label for="kd_kategori" class="form-label">Kategori</label>
                    <select name="kd_kategori" id="kd_kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->kd_kategori }}" {{ old('kd_kategori', $buku->kd_kategori) == $k->kd_kategori ? 'selected' : '' }}>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="cover" class="form-label">Cover Buku (Opsional)</label>
                    @if($buku->cover)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul_buku }}" width="100" class="img-thumbnail">
                        </div>
                    @endif
                    <input type="file" name="cover" id="cover" class="form-control" accept="image/*">
                    <div class="form-text">Kosongkan jika tidak ingin mengganti cover. Maksimal 2 MB.</div>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@stop
