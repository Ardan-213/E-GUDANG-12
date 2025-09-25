<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(){
        $data = array(
            'title' => 'Data Kategori',
            'menuSuperAdminKategori' => 'active',
            'kategori'               => Kategori::orderBy('kode_kategori', 'asc')->get(),
        );
        return view('superadmin/kategori/index', $data);
    }

    public function create(){
        $data = array(
            'title'              => 'Tambah Data Kategori',
            'menuSuperAdminKategori' => 'active',
        );
        return view('superadmin/kategori/create', $data);
    }

    public function tambah(Request $request)
    {
        $request -> validate([
            'kode_kategori'     => 'required|unique:kategoris,kode_kategori',
            'nama_kategori'     => 'required|unique:kategoris,nama_kategori',
        ],[
            'kode_kategori.required'         => 'Kode Tidak Boleh Kosong',
            'kode_kategori.unique'           => 'Kode Kategori Sudah Tersedia',
            'nama_kategori.required'         => 'Nama Tidak Boleh Kosong',
            'nama_kategori.unique'           => 'Nama Kategori Sudah Tersedia',
        ]);

        $kategori = new Kategori();
        $kategori->kode_kategori = $request->kode_kategori;
        $kategori->nama_kategori = $request->nama_kategori;
        $kategori->save();

        return redirect()->route('kategori')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function edit($id){
        $data = array(
            'title'                  => 'Edit Data Kategori',
            'menuSuperAdminKategori' => 'active',
            'kategori'               => Kategori::findOrFail($id),
        );
        return view('superadmin/kategori/edit', $data);
    }

    public function update(Request $request, $id){
        $request->validate([
            'kode_kategori'      => 'required|unique:kategoris,kode_kategori,' .$id,
            'nama_kategori'      => 'required'
        ],[
            'kode_kategori.required'         => 'Kode Tidak Boleh Kosong',
            'kode_kategori.unique'           => 'Kode Kategori Sudah Tersedia',
            'nama_kategori.required'         => 'Nama Tidak Boleh Kosong',
        ]);

        $kategori =  kategori::findOrFail($id);
        $kategori->kode_kategori = $request->kode_kategori;
        $kategori->nama_kategori = $request->nama_kategori;

        $kategori->save();

        return redirect()->route('kategori')->with('success', 'Data Berhasil Diupdate');
    }

    public function delete($id){
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return redirect()->route('kategori')->with('success', 'Data Berhasil Dihapus');
    }

    public function pdf()
    {
        $filename = now()->format('d-m-Y_H.i.s');
        $data = array(
            'kategori' => Kategori::get(),
            'tanggal'   => now()->format('d-m-Y '),
            'jam'       => now()->format('H.i.s'),
        );

        $pdf = Pdf::loadView('superadmin/kategori/pdf', $data);
        return $pdf->download('DataKategori_'.$filename. '.pdf');
    }
}
