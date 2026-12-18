@extends('adminlte::page')

@section('title', 'Tambah Buku')

@section('content_header')
    <h1>Tambah Data Buku</h1>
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

            <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="kd_buku" class="form-label">Kode Buku</label>
                    <input type="text" name="kd_buku" id="kd_buku" class="form-control" value="{{ old('kd_buku') }}" placeholder="Contoh: A03" required>
                </div>

                <div class="mb-3">
                    <label for="judul_buku" class="form-label">Judul Buku</label>
                    <input type="text" name="judul_buku" id="judul_buku" class="form-control" value="{{ old('judul_buku') }}" placeholder="Masukkan judul buku" required>
                </div>

                <div class="mb-3">
                    <label for="penulis" class="form-label">Penulis</label>
                    <input type="text" name="penulis" id="penulis" class="form-control" value="{{ old('penulis') }}" placeholder="Contoh: Tere Liye" required>
                </div>

                <div class="mb-3">
                    <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" id="tahun_terbit" class="form-control" value="{{ old('tahun_terbit') }}" placeholder="Contoh: 2024" required>
                </div>

                <div class="mb-3">
                    <label for="kd_kategori" class="form-label">Kategori</label>
                    <select name="kd_kategori" id="kd_kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->kd_kategori }}" {{ old('kd_kategori') == $k->kd_kategori ? 'selected' : '' }}>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="cover" class="form-label">Cover Buku (Opsional)</label>
                    <input type="file" name="cover" id="cover" class="form-control" accept="image/*">
                    <div class="form-text">Format: JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.</div>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@stop