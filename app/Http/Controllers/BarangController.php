<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarangController extends Controller
{
    public function index(){
        $user = Auth::user();

        if($user->jabatan == "SuperAdmin") {
            $data = array(
                'title'                 => 'Data Barang',
                'menuSuperAdminBarang'  => 'active',
                'barang'                => Barang::with('kategori')->get(),
            );
            return view('superadmin/barang/index', $data);
        }
        elseif($user->jabatan == "Admin") {
            $data = array(
                'title'                 => 'Data Barang',
                'menuAdminBarang'       => 'active',
                'barang'                => Barang::with('kategori')->get()
            );
            return view('admin/barang/index', $data);
        }
        else{
             $data = array(
                'title'                 => 'Data Barang',
                'menuKaryawanBarang'    => 'active',
                'barang'                => Barang::with('kategori')->get()
            );
            return view('karyawan/barang/index', $data);
        }
    }

    public function create(){
            $data = array(
                'title'              => 'Tambah Data Barang',
                'menuSuperAdminBarang' => 'active',
                'kategori'             => Kategori::get(),
            );
            return view('superadmin/barang/create', $data);

    }

    public function tambah(Request $request)
    {
        $request -> validate([
            'kategori_id'     => 'required',
            'kode_barang'     => 'required|unique:barangs,kode_barang',
            'nama_barang'     => 'required|unique:barangs,nama_barang',
            'jumlah_barang'   => 'required|integer|min:1',
        ],[
            'kategori_id.required'         => 'Kode Tidak Boleh Kosong',
            'kode_barang.required'         => 'Kode Barang Tidak Boleh Kosong',
            'kode_barang.unique'           => 'Kode Barang Sudah Tersedia',
            'nama_barang.required'         => 'Nama Barang Tidak Boleh Kosong',
            'nama_barang.unique'           => 'Nama Barang Sudah Tersedia',
            'jumlah_barang.integer'        => 'Jumlah Barang Harus Angka',
            'jumlah_barang.min'            => 'Jumlah Barang Minimal 1',
        ]);

        $barang = new barang();
        $barang->kategori_id = $request->kategori_id;
        $barang->kode_barang = $request->kode_barang;
        $barang->nama_barang = $request->nama_barang;
        $barang->jumlah_barang = $request->jumlah_barang;
        $barang->save();

        return redirect()->route('barang')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function edit($id){
        $data = array(
            'title'                  => 'Edit Data Barang',
            'menuSuperAdminBarang' => 'active',
            'barang'               => Barang::with('kategori')->findOrFail($id),
        );
        return view('superadmin/barang/edit', $data);
    }

    public function update(Request $request, $id){
         $request -> validate([
            'kode_barang'     => 'nullable',
            'nama_barang'     => 'required',
            'jumlah_barang'     => 'required|integer|min:10',
        ],[
            //'kode_barang.required'         => 'Kode Barang Tidak Boleh Kosong',
            //'kode_barang.unique'           => 'Kode Barang Sudah Tersedia',
            'nama_barang.required'         => 'Nama Barang Tidak Boleh Kosong',
            'jumlah_barang.required' => 'Jumlah Barang Tidak Boleh Kosong',
            'jumlah_barang.integer'  => 'Jumlah Barang Harus Angka',
            'jumlah_barang.min'      => 'Jumlah Barang Minimal 10',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->kode_barang = $request->kode_barang;
        $barang->nama_barang = $request->nama_barang;
        $barang->jumlah_barang = $request->jumlah_barang;

        $barang->save();

        return redirect()->route('barang')->with('success', 'Data Berhasil DiUpdate');
    }

    public function delete($id){
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang')->with('success', 'Barang Berhasil Dihapus');
    }

    public function pdf()
    {
        $filename = now()->format('d-m-Y_H.i.s');
        $data = array(
            'barang' => Barang::get(),
            'tanggal'   => now()->format('d-m-Y '),
            'jam'       => now()->format('H.i.s'),
        );

        $pdf = Pdf::loadView('superadmin/barang/pdf', $data);
        return $pdf->download('DataBarang_'.$filename. '.pdf');
    }
}
