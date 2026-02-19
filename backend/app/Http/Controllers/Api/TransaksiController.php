<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TransaksiResource;
use App\Http\Resources\PaymentResource;
use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TransaksiController extends Controller
{
    /**
     * Display user's transaksis
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Transaksi::with(['barang.user', 'user']);

        // Filter berdasarkan role
        if ($user->UserRole === 'Pembeli') {
            // Pembeli lihat transaksi mereka sendiri
            $query->where('UserID', $user->id);
        } elseif ($user->UserRole === 'Penjual') {
            // Penjual lihat transaksi untuk barang mereka
            $query->whereHas('barang', function ($q) use ($user) {
                $q->where('UserID', $user->id);
            });
        } elseif ($user->UserRole === 'Admin') {
            // Admin lihat semua transaksi
            // No filter needed
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('TransaksiStatus', $request->status);
        }

        $perPage = $request->get('per_page', 10);
        $transaksis = $query->latest()->paginate($perPage);

        return TransaksiResource::collection($transaksis);
    }

    /**
     * Display the specified transaksi
     */
    public function show(Request $request, $id)
    {
        $transaksi = Transaksi::with(['barang.user', 'user'])->findOrFail($id);
        $user = $request->user();

        // Check authorization
        $isOwner = $transaksi->UserID === $user->id;
        $isSeller = $transaksi->barang->UserID === $user->id;
        $isAdmin = $user->UserRole === 'Admin';

        if (!$isOwner && !$isSeller && !$isAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => new TransaksiResource($transaksi)
        ]);
    }

    /**
     * Store a newly created transaksi
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'BarangID' => 'required|exists:barangs,id',
            'TransaksiJumlah' => 'required|integer|min:1',
            'TransaksiAlamatPengiriman' => 'required|string',
            'TransaksiNamaPenerima' => 'required|string',
            'TransaksiTeleponPenerima' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Get barang info
        $barang = Barang::findOrFail($request->BarangID);

        // Validasi stok
        if ($barang->BarangStok < $request->TransaksiJumlah) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock. Available stock: ' . $barang->BarangStok
            ], 400);
        }

        // Validasi barang sudah divalidasi
        if ($barang->BarangValidasiAdmin !== 'Accepted') {
            return response()->json([
                'success' => false,
                'message' => 'Product is not available for purchase'
            ], 400);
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

        $transaksi = Transaksi::create([
            'UserID' => $request->user()->id,
            'BarangID' => $request->BarangID,
            'TransaksiNomorInvoice' => $invoiceNumber,
            'TransaksiStatus' => 'Pending',
            'TransaksiJumlah' => $request->TransaksiJumlah,
            'TransaksiTotalHarga' => $totalHarga,
            'TransaksiAlamatPengiriman' => $request->TransaksiAlamatPengiriman,
            'TransaksiNamaPenerima' => $request->TransaksiNamaPenerima,
            'TransaksiTeleponPenerima' => $request->TransaksiTeleponPenerima,
        ]);

        // Kurangi stok barang
        $barang->decrement('BarangStok', $request->TransaksiJumlah);

        $transaksi->load(['barang.user', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Transaction created successfully. Invoice: ' . $invoiceNumber,
            'data' => new TransaksiResource($transaksi)
        ], 201);
    }

    /**
     * Store multiple transaksis with single payment (bulk checkout)
     */
    public function storeBulk(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.BarangID' => 'required|exists:barangs,id',
            'items.*.TransaksiJumlah' => 'required|integer|min:1',
            'TransaksiAlamatPengiriman' => 'required|string',
            'TransaksiNamaPenerima' => 'required|string',
            'TransaksiTeleponPenerima' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Validate all items
        $totalHarga = 0;
        $itemsData = [];

        foreach ($request->items as $item) {
            $barang = Barang::find($item['BarangID']);
            
            if (!$barang) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found: ' . $item['BarangID']
                ], 404);
            }

            if ($barang->BarangStok < $item['TransaksiJumlah']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock for ' . $barang->BarangNama . '. Available: ' . $barang->BarangStok
                ], 400);
            }

            if ($barang->BarangValidasiAdmin !== 'Accepted') {
                return response()->json([
                    'success' => false,
                    'message' => $barang->BarangNama . ' is not available for purchase'
                ], 400);
            }

            $itemTotal = $barang->BarangHarga * $item['TransaksiJumlah'];
            $totalHarga += $itemTotal;

            $itemsData[] = [
                'barang' => $barang,
                'quantity' => $item['TransaksiJumlah'],
                'total' => $itemTotal
            ];
        }

        // Generate payment number
        $year = date('Y');
        $month = date('m');
        $lastPayment = Payment::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();

        $nextPaymentNumber = $lastPayment ? intval(substr($lastPayment->PaymentNomor, -5)) + 1 : 1;
        $paymentNumber = sprintf('PAY/%s/%s/%05d', $year, $month, $nextPaymentNumber);

        // Create payment
        $payment = Payment::create([
            'UserID' => $request->user()->id,
            'PaymentNomor' => $paymentNumber,
            'PaymentTotalHarga' => $totalHarga,
            'PaymentStatus' => 'Pending',
        ]);

        // Create transaksis for each item
        $transaksis = [];
        $lastInvoice = Transaksi::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();
        $nextInvoiceNumber = $lastInvoice ? intval(substr($lastInvoice->TransaksiNomorInvoice, -5)) + 1 : 1;

        foreach ($itemsData as $itemData) {
            $invoiceNumber = sprintf('INV/%s/%s/%05d', $year, $month, $nextInvoiceNumber);
            $nextInvoiceNumber++;

            $transaksi = Transaksi::create([
                'UserID' => $request->user()->id,
                'BarangID' => $itemData['barang']->id,
                'PaymentID' => $payment->id,
                'TransaksiNomorInvoice' => $invoiceNumber,
                'TransaksiStatus' => 'Pending',
                'TransaksiJumlah' => $itemData['quantity'],
                'TransaksiTotalHarga' => $itemData['total'],
                'TransaksiAlamatPengiriman' => $request->TransaksiAlamatPengiriman,
                'TransaksiNamaPenerima' => $request->TransaksiNamaPenerima,
                'TransaksiTeleponPenerima' => $request->TransaksiTeleponPenerima,
            ]);

            // Kurangi stok barang
            $itemData['barang']->decrement('BarangStok', $itemData['quantity']);

            $transaksis[] = $transaksi;
        }

        $payment->load(['transaksis.barang.user', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Checkout successful. Payment Number: ' . $paymentNumber . '. ' . count($transaksis) . ' items ordered.',
            'data' => new PaymentResource($payment)
        ], 201);
    }

    /**
     * Update transaksi status (by seller/admin)
     */
    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:Pending,Progress,Selesai,Ternilai'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $transaksi = Transaksi::with(['barang'])->findOrFail($id);
        $user = $request->user();

        // Check authorization (only seller or admin)
        $isSeller = $transaksi->barang->UserID === $user->id;
        $isAdmin = $user->UserRole === 'Admin';

        if (!$isSeller && !$isAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $transaksi->update(['TransaksiStatus' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Transaction status updated',
            'data' => new TransaksiResource($transaksi->load(['barang.user', 'user']))
        ]);
    }

    /**
     * Upload bukti pembayaran (by buyer)
     */
    public function uploadPayment(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'TransaksiTipePembayaran' => 'required|string',
            'TransaksiGambarBuktiPembayaran' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $transaksi = Transaksi::findOrFail($id);

        // Check ownership
        if ($transaksi->UserID !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $buktiPembayaran = $request->file('TransaksiGambarBuktiPembayaran');
        $buktiPembayaran->storeAs('public/statustransaksi', $buktiPembayaran->hashName());

        // Delete old payment proof if exists
        if ($transaksi->TransaksiGambarBuktiPembayaran) {
            Storage::delete('public/statustransaksi/' . $transaksi->TransaksiGambarBuktiPembayaran);
        }

        $transaksi->update([
            'TransaksiStatus' => 'Progress',
            'TransaksiTipePembayaran' => $request->TransaksiTipePembayaran,
            'TransaksiGambarBuktiPembayaran' => $buktiPembayaran->hashName(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment proof uploaded successfully',
            'data' => new TransaksiResource($transaksi->load(['barang.user', 'user']))
        ]);
    }

    /**
     * Submit rating and review (by buyer)
     */
    public function submitReview(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'TransaksiRating' => 'required|integer|min:1|max:5',
            'TransaksiKomentar' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $transaksi = Transaksi::findOrFail($id);

        // Check ownership
        if ($transaksi->UserID !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // Only can review if status is Selesai
        if ($transaksi->TransaksiStatus !== 'Selesai') {
            return response()->json([
                'success' => false,
                'message' => 'Can only review completed transactions'
            ], 400);
        }

        $transaksi->update([
            'TransaksiStatus' => 'Ternilai',
            'TransaksiRating' => $request->TransaksiRating,
            'TransaksiKomentar' => $request->TransaksiKomentar,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully',
            'data' => new TransaksiResource($transaksi->load(['barang.user', 'user']))
        ]);
    }

    /**
     * Cancel transaksi (by buyer, only if Pending)
     */
    public function cancel(Request $request, $id)
    {
        $transaksi = Transaksi::with('barang')->findOrFail($id);

        // Check ownership
        if ($transaksi->UserID !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // Only can cancel if still Pending
        if ($transaksi->TransaksiStatus !== 'Pending') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot cancel transaction with status: ' . $transaksi->TransaksiStatus
            ], 400);
        }

        // Restore stock
        $transaksi->barang->increment('BarangStok', $transaksi->TransaksiJumlah);

        // Delete transaction
        $transaksi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Transaction cancelled successfully'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
