<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

use App\Models\Barang;
use App\Models\Transaksi;
// use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AdminValidasiBarangController extends Controller
{
    public function index()
    {
        $status = "Pending";
        $barangs = Barang::where('BarangValidasiAdmin', $status)->latest()->paginate(10);
        return view('admin.validasibarang.index', compact('barangs'));
    }
    public function indexdenganfilter(Request $request)
    {
        $status = $request->input('BarangValidasiAdmin');
        $barangs = Barang::where('BarangValidasiAdmin', $status)->latest()->paginate(10);
        return view('admin.validasibarang.index', compact('barangs'));
    }

    public function updateaccept($id): RedirectResponse
    {
        $barang = Barang::findOrFail($id);
        $barang->update([
            'BarangValidasiAdmin' => 'Accepted',
        ]);
        return redirect()->route('admin.validasibarang.index')->with('success', 'Data Berhasil Diubah!');
    }
    public function updatedecline($id): RedirectResponse
    {
        $barang = Barang::findOrFail($id);
        $barang->update([
            'BarangValidasiAdmin' => 'Declined',
        ]);
        return redirect()->route('admin.validasibarang.index')->with('success', 'Data Berhasil Diubah!');
    }
}
