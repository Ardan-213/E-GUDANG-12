@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-plus mr-2"></i>
        {{ $title }}
    </h1>
    <p>
        Selamat Datang Di E-GUDANG
    </p>

    <div class="card">
        <div class="card-header">
            <a href="{{ route('barang') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>

        </div>
        <div class="card-body">
            <form action="{{ route('barangTambah') }}" method="post">
                @csrf
                <div class="row mb-2">
                    <div class="col-xl-12 mb-2">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Nama Kategori :
                        </label>
                        <select name="kategori_id" class="form-control @error('kategori_id')
                            is-invalid @enderror">
                            <option selected disabled>--Pilih Kategori--</option>
                            @foreach ($kategori as $item)
                                <option value="{{ $item->id }}">{{ $item->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-xl-6 mb-2">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Kode Barang :
                        </label>
                        <input type="kode_barang" name="kode_barang" class="form-control @error('kode_barang')
                            is-invalid @enderror">
                        @error('kode_barang')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                    <div class="col-xl-6">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Nama Barang :
                        </label>
                        <input type="nama_barang" name="nama_barang" class="form-control @error('nama_barang')
                            is-invalid @enderror">
                        @error('nama_barang')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-xl-12 mb-2">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Jumlah Barang :
                        </label>

                        <input list="jumlahOptions" type="number" name="jumlah_barang"
                            class="form-control @error('jumlah_barang') is-invalid @enderror"
                            placeholder="Pilih atau ketik jumlah">

                        <datalist id="jumlahOptions">
                            <option value="50">
                            <option value="100">
                            <option value="150">
                            <option value="200">
                        </datalist>

                        @error('jumlah_barang')
                            <small class="text-danger">{{ $message }}</small>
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

