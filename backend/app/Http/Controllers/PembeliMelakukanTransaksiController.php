<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

use App\Models\Barang;
use App\Models\Transaksi;
// use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PembeliMelakukanTransaksiController extends Controller
{
    public function index(): View
    {
        $barangs = Barang::latest()->paginate(10);
        return view('pembeli.melakukantransaksi.index', compact('barangs'));
    }
    // public function create(string $id) : View
    // {
    //     $barang = Barang::findOrFail($id);
    //     return view('pembeli.melakukantransaksi.create', compact('barang'));
    // }
    public function create(string $id): View
    {
        $status = 'Ternilai';
        $transaksis = Transaksi::where('BarangID', $id)
            ->when($status, function ($query, $status) {
                return $query->where('TransaksiStatus', $status);
            })
            ->latest()->paginate(10);;

        $totalTransaksi = Transaksi::where('BarangID', $id)
            ->when($status, function ($query, $status) {
                return $query->where('TransaksiStatus', $status);
            })
            ->sum('TransaksiJumlah');

        $barang = Barang::findOrFail($id);
        return view('pembeli.melakukantransaksi.show', compact('barang', 'transaksis', 'totalTransaksi'));
    }
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'TransaksiJumlah'         => 'required|numeric|min:1',
            'TransaksiAlamatPengiriman' => 'required',
            'TransaksiNamaPenerima'    => 'required',
            'TransaksiTeleponPenerima' => 'required',
        ]);

        // Get barang info
        $barang = Barang::findOrFail($request->BarangID);

        // Validasi stok
        if ($barang->BarangStok < $request->TransaksiJumlah) {
            return redirect()->back()->with(['error' => 'Stok tidak mencukupi! Stok tersedia: ' . $barang->BarangStok]);
        }

        // Generate invoice number
        $year = date('Y');
        $month = date('m');
        $lastInvoice = Transaksi::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();
        
        $nextNumber = $lastInvoice ? intval(substr($lastInvoice->TransaksiNomorInvoice, -5)) + 1 : 1;
        $invoiceNumber = sprintf('INV/%s/%s/%05d', $year, $month, $nextNumber);

        // Calculate total harga
        $totalHarga = $barang->BarangHarga * $request->TransaksiJumlah;

        $user = Auth::user();
        Transaksi::create([
            'UserID'                  => $user->id,
            'BarangID'                => $request->BarangID,
            'TransaksiNomorInvoice'   => $invoiceNumber,
            'TransaksiStatus'         => 'Pending',
            'TransaksiJumlah'         => $request->TransaksiJumlah,
            'TransaksiTotalHarga'     => $totalHarga,
            'TransaksiAlamatPengiriman' => $request->TransaksiAlamatPengiriman,
            'TransaksiNamaPenerima'    => $request->TransaksiNamaPenerima,
            'TransaksiTeleponPenerima' => $request->TransaksiTeleponPenerima,
            'TransaksiGambarBuktiPembayaran' => null,
            'TransaksiTipePembayaran'  => null,
            'TransaksiKomentar'        => null,
            'TransaksiRating'          => null,
        ]);

        // Kurangi stok barang
        $barang->decrement('BarangStok', $request->TransaksiJumlah);

        return redirect()->route('pembeli.melakukantransaksi.show', $request->BarangID)->with(['success' => 'Transaksi berhasil dibuat! Invoice: ' . $invoiceNumber]);
    }

    public function show(string $id): View
    {
        $status = 'Ternilai';
        $transaksis = Transaksi::where('BarangID', $id)
            ->when($status, function ($query, $status) {
                return $query->where('TransaksiStatus', $status);
            })
            ->latest()->paginate(10);;

        $totalTransaksi = Transaksi::where('BarangID', $id)
            ->when($status, function ($query, $status) {
                return $query->where('TransaksiStatus', $status);
            })
            ->sum('TransaksiJumlah');

        $barang = Barang::findOrFail($id);
        return view('pembeli.melakukantransaksi.show', compact('barang', 'transaksis', 'totalTransaksi'));
    }
}
