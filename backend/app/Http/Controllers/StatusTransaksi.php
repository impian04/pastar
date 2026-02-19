<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

use App\Models\Barang;
use App\Models\Transaksi;
// use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
class StatusTransaksi extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;
        $userRole = $user->UserRole;
        $status = "Pending";
    
        if ($userRole == "Pembeli") {
            // For buyers, filter transactions by the buyer's UserID
            $transaksis = Transaksi::where('UserID', $userId)
                ->when($status, function ($query, $status) {
                    return $query->where('TransaksiStatus', $status);
                })
                ->latest()->paginate(10);;
        } elseif ($userRole == "Penjual") {
            // For sellers, filter transactions by the seller's UserID through the related Barang table
            $transaksis = Transaksi::whereHas('barang', function ($query) use ($userId) {
                    $query->where('UserID', $userId);
                })
                ->when($status, function ($query, $status) {
                    return $query->where('TransaksiStatus', $status);
                })
                ->latest()->paginate(10);;
        }
        elseif ($userRole == "Admin") {
            // For sellers, filter transactions by the seller's UserID through the related Barang table
            $transaksis = Transaksi::when($status, function ($query, $status) {
                    return $query->where('TransaksiStatus', $status);
                })
                ->latest()->paginate(10);;
        }
        return view('statustransaksi.index', compact('user', 'status', 'transaksis'));
    }
    public function indexdenganfilter(Request $request)
    {
        $user = Auth::user();
        $userId = $user->id;
        $userRole = $user->UserRole;
        $status = $request->input('StatusTransaksi');
    
        if ($userRole == "Pembeli") {
            // For buyers, filter transactions by the buyer's UserID
            $transaksis = Transaksi::where('UserID', $userId)
                ->when($status, function ($query, $status) {
                    return $query->where('TransaksiStatus', $status);
                })
                ->latest()->paginate(10);;
        } elseif ($userRole == "Penjual") {
            // For sellers, filter transactions by the seller's UserID through the related Barang table
            $transaksis = Transaksi::whereHas('barang', function ($query) use ($userId) {
                    $query->where('UserID', $userId);
                })
                ->when($status, function ($query, $status) {
                    return $query->where('TransaksiStatus', $status);
                })
                ->latest()->paginate(10);;
        }
        elseif ($userRole == "Admin") {
            // For sellers, filter transactions by the seller's UserID through the related Barang table
            $transaksis = Transaksi::when($status, function ($query, $status) {
                    return $query->where('TransaksiStatus', $status);
                })
                ->latest()->paginate(10);;
        }
    
        return view('statustransaksi.index', compact('user', 'status', 'transaksis'));
    }
    
    public function update(Request $request, $id): RedirectResponse
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'TransaksiStatus' => $request->input('TransaksiStatus'),
        ]);
        return redirect()->route('statustransaksi.index')->with('success', 'Data Berhasil Diubah!');
    
    }

    public function editpembayaranget($id): View
    {
        $transaksi = Transaksi::findOrFail($id);
        return view('statustransaksi.editpembayaran', compact('transaksi'));
    
    }
    public function updatepembayaranpost(Request $request, $id): RedirectResponse
    {
        $request->validate([
            // 'TransaksiStatus' => 'required',
            'TransaksiTipePembayaran' => 'required',
            'TransaksiGambarBuktiPembayaran' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);
        $TransaksiGambarBuktiPembayaran = $request->file('TransaksiGambarBuktiPembayaran');
        $TransaksiGambarBuktiPembayaran->storeAs('public/statustransaksi', $TransaksiGambarBuktiPembayaran->hashName());
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'TransaksiStatus' => 'Progress',
            'TransaksiTipePembayaran' => $request->input('TransaksiTipePembayaran'),
            'TransaksiGambarBuktiPembayaran'      => $TransaksiGambarBuktiPembayaran->hashName(),
        ]);
        return redirect()->route('statustransaksi.index')->with('success', 'Data Berhasil Diubah!');
        
    }
    public function editpenilaianget($id): View
    {
        $transaksi = Transaksi::findOrFail($id);
        return view('statustransaksi.editpenilaian', compact('transaksi'));
    
    }
    public function updatepenilaianpost(Request $request, $id): RedirectResponse
    {
        $request->validate([
            // 'TransaksiStatus' => 'required',
            'TransaksiKomentar' => 'required',
            'TransaksiRating' => 'required',
        ]);
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'TransaksiStatus' => 'Ternilai',
            'TransaksiKomentar' => $request->input('TransaksiKomentar'),
            'TransaksiRating'      => $request->input('TransaksiRating'),
        ]);
        return redirect()->route('statustransaksi.index')->with('success', 'Data Berhasil Diubah!');
    
    }
}
