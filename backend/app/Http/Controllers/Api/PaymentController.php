<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    /**
     * Display user's payments
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Payment::with(['transaksis.barang.user', 'user']);

        // Filter berdasarkan role
        if ($user->UserRole === 'Pembeli') {
            $query->where('UserID', $user->id);
        } elseif ($user->UserRole === 'Penjual') {
            $query->whereHas('transaksis.barang', function ($q) use ($user) {
                $q->where('UserID', $user->id);
            });
        }

        if ($request->has('status')) {
            $query->where('PaymentStatus', $request->status);
        }

        $perPage = $request->get('per_page', 10);
        $payments = $query->latest()->paginate($perPage);

        return PaymentResource::collection($payments);
    }

    /**
     * Display the specified payment
     */
    public function show(Request $request, $id)
    {
        $payment = Payment::with(['transaksis.barang.user', 'user'])->findOrFail($id);
        $user = $request->user();

        // Check authorization
        $isOwner = $payment->UserID === $user->id;
        $isSeller = $payment->transaksis->contains(function ($transaksi) use ($user) {
            return $transaksi->barang->UserID === $user->id;
        });
        $isAdmin = $user->UserRole === 'Admin';

        if (!$isOwner && !$isSeller && !$isAdmin) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json(['success' => true, 'data' => new PaymentResource($payment)]);
    }

    /**
     * Upload bukti pembayaran (by buyer)
     */
    public function uploadBukti(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'PaymentTipePembayaran' => 'required|string',
            'PaymentGambarBukti' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
        }

        $payment = Payment::with(['transaksis'])->findOrFail($id);
        $user = $request->user();

        if ($payment->UserID !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($payment->PaymentStatus !== 'Pending') {
            return response()->json(['success' => false, 'message' => 'Payment already processed'], 400);
        }

        // Delete old proof if exists
        if ($payment->PaymentGambarBukti) {
            Storage::delete('public/statustransaksi/' . $payment->PaymentGambarBukti);
        }

        // Upload new proof
        $buktiPembayaran = $request->file('PaymentGambarBukti');
        $buktiPembayaran->storeAs('public/statustransaksi', $buktiPembayaran->hashName());

        // Update payment
        $payment->update([
            'PaymentTipePembayaran' => $request->PaymentTipePembayaran,
            'PaymentGambarBukti' => $buktiPembayaran->hashName(),
            'PaymentStatus' => 'Paid'
        ]);

        // Update all transaksis status to Progress
        foreach ($payment->transaksis as $transaksi) {
            $transaksi->update([
                'TransaksiStatus' => 'Progress',
                'TransaksiTipePembayaran' => $request->PaymentTipePembayaran,
                'TransaksiGambarBuktiPembayaran' => $buktiPembayaran->hashName()
            ]);
        }

        $payment->load(['transaksis.barang.user', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Payment proof uploaded successfully. All transactions updated to Progress',
            'data' => new PaymentResource($payment)
        ]);
    }

    /**
     * Cancel payment (by buyer)
     */
    public function cancel(Request $request, $id)
    {
        $payment = Payment::with(['transaksis.barang'])->findOrFail($id);
        $user = $request->user();

        if ($payment->UserID !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($payment->PaymentStatus !== 'Pending') {
            return response()->json(['success' => false, 'message' => 'Only pending payment can be cancelled'], 400);
        }

        // Restore stock for all transaksis
        foreach ($payment->transaksis as $transaksi) {
            $transaksi->barang->increment('BarangStok', $transaksi->TransaksiJumlah);
            $transaksi->delete();
        }

        $payment->update(['PaymentStatus' => 'Cancelled']);

        return response()->json(['success' => true, 'message' => 'Payment and all transactions cancelled successfully']);
    }
}

