<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BarangResource;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class BarangController extends Controller
{
    /**
     * Display a listing of barangs (public - untuk catalog)
     */
    public function index(Request $request)
    {
        $query = Barang::with(['user', 'transaksis'])
            ->where('BarangValidasiAdmin', 'Accepted');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('BarangNama', 'like', "%{$search}%");
        }

        // Filter by price range
        if ($request->has('min_price')) {
            $query->where('BarangHarga', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('BarangHarga', '<=', $request->max_price);
        }

        // Filter by availability
        if ($request->has('available') && $request->available) {
            $query->where('BarangStok', '>', 0);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 12);
        $barangs = $query->paginate($perPage);

        return BarangResource::collection($barangs);
    }

    /**
     * Display the specified barang (public)
     */
    public function show($id)
    {
        $barang = Barang::with(['user', 'transaksis'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new BarangResource($barang)
        ]);
    }

    /**
     * Get barangs by current user (penjual only)
     */
    public function myBarangs(Request $request)
    {
        $query = Barang::where('UserID', $request->user()->id);

        // Filter by status
        if ($request->has('status')) {
            $query->where('BarangValidasiAdmin', $request->status);
        }

        $perPage = $request->get('per_page', 10);
        $barangs = $query->latest()->paginate($perPage);

        return BarangResource::collection($barangs);
    }

    /**
     * Store a newly created barang
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'BarangNama'      => 'required|string|max:255',
            'BarangKategori'  => 'required|string|max:255',
            'BarangHarga'     => 'required|numeric|min:0',
            'BarangStok'      => 'required|integer|min:0',
            'BarangDeskripsi' => 'nullable|string',
            'BarangGambar'    => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $barangData = [
            'UserID'             => $request->user()->id,
            'BarangNama'         => $request->BarangNama,
            'BarangKategori'     => $request->BarangKategori,
            'BarangHarga'        => $request->BarangHarga,
            'BarangStok'         => $request->BarangStok,
            'BarangDeskripsi'    => $request->BarangDeskripsi,
            'BarangValidasiAdmin' => 'Pending',
        ];

        if ($request->hasFile('BarangGambar')) {
            $BarangGambar = $request->file('BarangGambar');
            $BarangGambar->storeAs('public/barangs/', $BarangGambar->hashName());
            $barangData['BarangGambar'] = $BarangGambar->hashName();
        }

        $barang = Barang::create($barangData);

        return response()->json([
            'success' => true,
            'message' => 'Barang created successfully. Waiting for admin validation.',
            'data' => new BarangResource($barang)
        ], 201);
    }

    /**
     * Update the specified barang
     */
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        // Check ownership
        if ($barang->UserID !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'BarangNama'      => 'required|string|max:255',
            'BarangKategori'  => 'required|string|max:255',
            'BarangHarga'     => 'required|numeric|min:0',
            'BarangStok'      => 'required|integer|min:0',
            'BarangDeskripsi' => 'nullable|string',
            'BarangGambar'    => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $updateData = [
            'BarangNama'      => $request->BarangNama,
            'BarangKategori'  => $request->BarangKategori,
            'BarangHarga'     => $request->BarangHarga,
            'BarangStok'      => $request->BarangStok,
            'BarangDeskripsi' => $request->BarangDeskripsi,
        ];

        if ($request->hasFile('BarangGambar')) {
            $BarangGambar = $request->file('BarangGambar');
            $BarangGambar->storeAs('public/barangs/', $BarangGambar->hashName());
            
            // Delete old image if exists
            if ($barang->BarangGambar) {
                Storage::delete('public/barangs/' . $barang->BarangGambar);
            }
            
            $updateData['BarangGambar'] = $BarangGambar->hashName();
        }

        $barang->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Barang updated successfully',
            'data' => new BarangResource($barang)
        ]);
    }

    /**
     * Remove the specified barang
     */
    public function destroy(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        // Check ownership
        if ($barang->UserID !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        Storage::delete('public/penjual/mengelolabarang/' . $barang->BarangGambar);
        $barang->delete();

        return response()->json([
            'success' => true,
            'message' => 'Barang deleted successfully'
        ]);
    }

    /**
     * Admin: Get all barangs for validation
     */
    public function adminIndex(Request $request)
    {
        $query = Barang::with('user');

        if ($request->has('status')) {
            $query->where('BarangValidasiAdmin', $request->status);
        } else {
            $query->where('BarangValidasiAdmin', 'Pending');
        }

        $perPage = $request->get('per_page', 10);
        $barangs = $query->latest()->paginate($perPage);

        return BarangResource::collection($barangs);
    }

    /**
     * Admin: Validate barang (accept/decline)
     */
    public function adminValidate(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:Accepted,Declined'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $barang = Barang::findOrFail($id);
        $barang->update([
            'BarangValidasiAdmin' => $request->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Barang validation updated',
            'data' => new BarangResource($barang)
        ]);
    }

    /**
     * Get reviews for a specific barang
     */
    public function getReviews($id)
    {
        $barang = Barang::findOrFail($id);
        
        // Get transaksi dengan rating untuk barang ini
        $reviews = $barang->transaksis()
            ->whereNotNull('TransaksiRating')
            ->with(['user'])
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($transaksi) {
                return [
                    'id' => $transaksi->id,
                    'rating' => $transaksi->TransaksiRating,
                    'comment' => $transaksi->TransaksiKomentar,
                    'user_name' => $transaksi->user->UserNama,
                    'created_at' => $transaksi->updated_at->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $reviews,
            'total' => $reviews->count(),
        ]);
    }
}
