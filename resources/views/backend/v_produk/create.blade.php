@extends('backend.v_layouts.app')

@section('content')
<!-- contentAwal -->

<div class="container-fluid">
    <div class="row">
        <div class="col-12">

            <div class="card">
                <form class="form-horizontal"
                      action="{{ route('backend.produk.store') }}"
                      method="post"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="card-body">
                        <h4 class="card-title">{{ $judul }}</h4>

                        <div class="row">

                            {{-- Kolom Kiri: Foto Produk --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Foto</label>
                                    <img class="foto-preview">

                                    <input type="file"
                                           name="foto"
                                           class="form-control @error('foto') is-invalid @enderror"
                                           onchange="priviewFoto()">

                                    @error('foto')
                                        <div class="invalid-feedback alert-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Kolom Kanan: Detail Produk --}}
                            <div class="col-md-8">

                                <div class="form-group">
                                    <label>Kategori</label>

                                    <select name="kategori_id"
                                            class="form-control @error('kategori_id') is-invalid @enderror">
                                        <option value="" selected>--Pilih Kategori--</option>

                                        @foreach ($kategori as $k)
                                            <option value="{{ $k->id }}">
                                                {{ $k->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('kategori_id')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                {{-- Nama Produk --}}
                                <div class="form-group">
                                    <label>Nama Produk</label>

                                    <input type="text"
                                           name="nama_produk"
                                           class="form-control @error('nama_produk') is-invalid @enderror"
                                           value="{{ old('nama_produk') }}"
                                           placeholder="Masukkan Nama Produk">

                                    @error('nama_produk')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                {{-- Detail --}}
                                <div class="form-group">
                                    <label>Detail</label><br>

                                    <textarea name="detail"
                                              id="ckeditor"
                                              class="form-control @error('detail') is-invalid @enderror">{{ old('detail') }}</textarea>

                                    @error('detail')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                {{-- Harga --}}
                                <div class="form-group">
                                    <label>Harga</label>

                                    <input type="text"
                                           name="harga"
                                           value="{{ old('harga') }}"
                                           class="form-control @error('harga') is-invalid @enderror"
                                           placeholder="Masukkan Harga Produk"
                                           onkeypress="return hanyaAngka(event)">

                                    @error('harga')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                {{-- Berat --}}
                                <div class="form-group">
                                    <label>Berat (gram/kg)</label>

                                    <input type="text"
                                           name="berat"
                                           value="{{ old('berat') }}"
                                           class="form-control @error('berat') is-invalid @enderror"
                                           placeholder="Masukkan Berat Produk"
                                           onkeypress="return hanyaAngka(event)">

                                    @error('berat')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                {{-- Stok --}}
                                <div class="form-group">
                                    <label>Stok</label>

                                    <input type="text"
                                           name="stok"
                                           value="{{ old('stok') }}"
                                           class="form-control @error('stok') is-invalid @enderror"
                                           placeholder="Masukkan Stok Produk"
                                           onkeypress="return hanyaAngka(event)">

                                    @error('stok')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Akhir card-body utama --}}
                    <div class="border-top">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>

                            <a href="{{ route('backend.produk.index') }}">
                                <button type="button" class="btn btn-secondary">
                                    Kembali
                                </button>
                            </a>
                        </div>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

@endsection
