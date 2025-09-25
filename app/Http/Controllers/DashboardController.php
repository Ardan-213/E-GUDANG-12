<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $data = array(
            "title" => "Dashboard",
            "menuDashboard" => "active",
            "jumlahUser"    =>User::count(),
            "jumlahKategori"    =>Kategori::count(),
            "jumlahBarang"    =>Barang::count(),
        );
        return view('dashboard', $data);
    }
}
