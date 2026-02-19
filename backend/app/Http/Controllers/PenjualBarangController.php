<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

use App\Models\Barang;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

use App\Models\Transaksi;
class PenjualBarangController extends Controller
{
    public function index() : View
    {
        // $barangs = Barang::latest()->paginate(10);
        $user = Auth::user();
        $barangs = Barang::where('UserID', $user->id)->latest()->paginate(10);
        return view('penjual.mengelolabarang.index', compact('barangs'));
    }
    public function indexdenganfilter(Request $request)
    {
        $user = Auth::user();
        $status = $request->input('BarangValidasiAdmin');
        $barangs = Barang::where('UserID', $user->id)->where('BarangValidasiAdmin', $status)->latest()->paginate(10);
        return view('penjual.mengelolabarang.index', compact('barangs'));
    }
    public function create() : View
    {
        return view('penjual.mengelolabarang.create');
    }
    public function store(Request $request) : RedirectResponse
    {
        $request->validate([
            'BarangNama'         => 'required',
            'BarangHarga'        => 'required|numeric|min:0',
            'BarangStok'         => 'required|numeric|min:0',
            'BarangGambar'       => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'BarangDeskripsi'    => 'required',
        ]);
        $BarangGambar = $request->file('BarangGambar');
        $BarangGambar->storeAs('public/penjual/mengelolabarang/', $BarangGambar->hashName());

        $user = Auth::user();
        Barang::create([
            'UserID'             => $user->id,
            'BarangNama'         => $request->BarangNama,
            'BarangHarga'        => $request->BarangHarga,
            'BarangStok'         => $request->BarangStok,
            'BarangGambar'       => $BarangGambar->hashName(),
            'BarangDeskripsi'    => $request->BarangDeskripsi,
            'BarangValidasiAdmin'    => 'Pending',
        ]);
        return redirect()->route('penjual.mengelolabarang.index')->with(['success' => 'Data Berhasil Disimpan!, Tolong Tunggu Validasi Admin']);
    }

    public function show(string $id): View
    {
        $status = 'Ternilai';
        $transaksis = Transaksi::where('BarangID', $id)
        ->when($status, function ($query, $status) {
            return $query->where('TransaksiStatus', $status);
        })
        ->latest()->paginate(10);;
        $barang = Barang::findOrFail($id);
        return view('penjual.mengelolabarang.show', compact('barang'), compact('transaksis'));
    }

    public function edit(string $id): View
    {
        $barang = Barang::findOrFail($id);
        return view('penjual.mengelolabarang.edit', compact('barang'));
    }
    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'BarangNama'         => 'required',
            'BarangHarga'        => 'required|numeric|min:0',
            'BarangStok'         => 'required|numeric|min:0',
            'BarangGambar'       => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'BarangDeskripsi'    => 'required',
        ]);

        $barang = Barang::findOrFail($id);
        $user = Auth::user();
        
        $updateData = [
            'UserID'             => $user->id,
            'BarangNama'         => $request->BarangNama,
            'BarangHarga'        => $request->BarangHarga,
            'BarangStok'         => $request->BarangStok,
            'BarangDeskripsi'    => $request->BarangDeskripsi,
        ];

        if ($request->hasFile('BarangGambar')) {
            $BarangGambar = $request->file('BarangGambar');
            $BarangGambar->storeAs('public/penjual/mengelolabarang/', $BarangGambar->hashName());
            Storage::delete('public/penjual/mengelolabarang/'.$barang->BarangGambar);
            $updateData['BarangGambar'] = $BarangGambar->hashName();
        }

        $barang->update($updateData);
        return redirect()->route('penjual.mengelolabarang.index')->with(['success' => 'Data Berhasil Diubah!']);
    }
    // public function updatebarangvalidasiadmin(Request $request, $id)
    // {
    //     $barang = Barang::findOrFail($id);
    //     $barang::update(['BarangValidasiAdmin' => $request->BarangValidasiAdmin]);
    //     return redirect()->route('admin.index')->with(['success' => 'BarangValidasiAdmin Berhasil Diubah!']);

    // }
    public function destroy($id) : RedirectResponse
    {
        $barang = Barang::findOrFail($id);
        Storage::delete('public/penjual/mengelolabarang/'. $barang->BarangGambar);
        $barang->delete();
        return redirect()->route('penjual.mengelolabarang.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }

}
