@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-edit mr-2"></i>
        {{ $title }}
    </h1>
    <p>
        Selamat Datang Di E-GUDANG
    </p>

    <div class="card">
        <div class="card-header">
            <a href="{{ route('kategori') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>

        </div>
        <div class="card-body">
            <form action="{{ route('kategoriUpdate', $kategori->id) }}" method="post">
                @csrf
                <div class="row mb-2">
                    <div class="col-xl-6 mb-1">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Kode Kategori :
                        </label>
                        <input type="text" name="kode_kategori" class="form-control @error('kode_kategori')
                            is-invalid @enderror" value="{{ $kategori->kode_kategori }}">
                        @error('kode_kategori')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                    <div class="col-xl-6">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Nama Kategori :
                        </label>
                        <input type="nama_kategori" name="nama_kategori" class="form-control @error('nama_kategori')
                            is-invalid @enderror" value="{{ $kategori->nama_kategori }}">
                        @error('nama_kategori')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fas fa-save mr-2">
                            Simpan
                        </i>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

