<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;
use App\Models\User;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'))->with('user', $user);
    }

    public function edit(string $id): View
    {
        $user = User::findOrFail($id);
        return view('profile.edit', compact('user'));
    }
    public function updatesellerstatus(Request $request): redirectResponse
    {
        $user = Auth::user();
        if ($user->UserSellerStatus == "Aktif") {
            $user->update(
                [
                    'UserSellerStatus' => "Nonaktif",
                ]
            );
        } else if ($user->UserSellerStatus == "Nonaktif") {
            $user->update(
                [
                    'UserSellerStatus' => "Aktif",
                ]
            );
        } else if ($user->UserSellerStatus == "None") {
            $user->update(
                [
                    'UserSellerStatus' => "Aktif",
                ]
            );
        }
        return redirect()->route('profile.index')->with(['success' => 'Data Berhasil Diubah!']);
    }
    public function update(Request $request, $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        // Validasi berbeda untuk setiap role
        $rules = [
            'UserNama'           => 'required',
            'UserEmail'          => 'required|email',
            'UserNomorTelepon'   => 'required',
        ];

        if ($request->UserRole == "Penjual") {
            $rules['UserNamaToko'] = 'required';
            $rules['UserSellerStatus'] = 'required';
        }

        // Password optional - hanya validate jika diisi
        if ($request->filled('UserPassword')) {
            $rules['UserPassword'] = 'required|min:6';
        }

        // Gambar optional - hanya validate jika diupload
        if ($request->hasFile('UserGambar')) {
            $rules['UserGambar'] = 'image|mimes:jpeg,jpg,png|max:2048';
        }

        $request->validate($rules);

        // Siapkan data update
        $updateData = [
            'UserNama'        => $request->UserNama,
            'UserEmail'       => $request->UserEmail,
            'UserNomorTelepon' => $request->UserNomorTelepon,
        ];

        // Tambahkan field khusus penjual
        if ($request->UserRole == "Penjual") {
            $updateData['UserNamaToko'] = $request->UserNamaToko;
            $updateData['UserSellerStatus'] = $request->UserSellerStatus;
        }

        // Update password hanya jika diisi
        if ($request->filled('UserPassword')) {
            $updateData['UserPassword'] = bcrypt($request->UserPassword);
        }

        // Update gambar jika diupload
        if ($request->hasFile('UserGambar')) {
            $UserGambar = $request->file('UserGambar');
            $UserGambar->storeAs('public/users', $UserGambar->hashName());

            // Hapus gambar lama
            if ($user->UserGambar) {
                Storage::delete('public/users/' . $user->UserGambar);
            }

            $updateData['UserGambar'] = $UserGambar->hashName();
        }

        // Update alamat jika ada
        if ($request->filled('UserAlamat')) {
            $updateData['UserAlamat'] = $request->UserAlamat;
        }

        $user->update($updateData);

        return redirect()->route('profile.index')->with(['success' => 'Data Berhasil Diubah!']);
    }
    public function show($id): View
    {
        $user = User::findOrFail($id);
        return view('profile.show', compact('user'));
    }
}
