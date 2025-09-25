@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-list mr-2"></i>
        {{ $title }}
    </h1>
    <p>
        Selamat Datang Di E-GUDANG
    </p>

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between">
            <div class="mb-1 mr-2">
                <a href="{{ route('barangCreate') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Data
                </a>
            </div>
            <div>
                <a href="{{ route('barangPdf') }}" class="btn btn-sm btn-danger">
                    <i class="fas fa-file-pdf mr-2"></i>
                    PDF
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-primary text-white">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Kode Barang</th>
                            <th>Nama Kategori</th>
                            <th>Nama Barang</th>
                            <th>Jumlah Barang</th>
                            <th>
                                <i class="fas fa-cog"></i>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($barang as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center">{{ $item->kode_barang }}</td>
                                <td class="text-center">
                                    <span class="badge badge-dark">
                                        {{ $item->kategori->nama_kategori }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $item->nama_barang }}</td>
                                <td class="text-center">{{ $item->jumlah_barang }}</td>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-info" data-toggle="modal" data-target="#modalBarangShow{{ $item->id }}">
                                        <i class="fas fa-eye"></i>
                                    </button>

                                    <a href="{{ route('barangEdit', $item->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                     <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#modalBarangDelete{{ $item->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    @include('superadmin.barang.modal')
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

