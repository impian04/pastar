<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Barang;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function registerget()
    {
        return view('auth.register');
    }

    public function registerpost(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'UserNama'     => 'required|string|max:255',
            'UserRole'     => 'required|string|max:255',
            'UserEmail'    => 'required|string|max:255|unique:users',
            'UserPassword' => 'required|string|max:255',
            'UserNomorTelepon'   => 'required|string|max:255',
            'UserGambar'   => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $UserGambar = $request->file('UserGambar');
        $UserGambar->storeAs('public/users/', $UserGambar->hashName());

        $user = User::create([
            'UserNama'         => $request->UserNama,
            'UserNamaToko'     => $request->UserNamaToko ?? null,
            'UserRole'         => $request->UserRole,
            'UserSellerStatus' => $request->UserSellerStatus ?? 'None',
            'UserEmail'        => $request->UserEmail,
            'UserPassword'     => Hash::make($request->UserPassword),
            'UserNomorTelepon' => $request->UserNomorTelepon,
            'UserGambar'       => $UserGambar->hashName(),
        ]);

        return view('auth.login');
    }

    public function loginget()
    {
        return view('auth.login');
    }

    public function loginpost(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'UserEmail' => 'required|string',
            'UserPassword' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::where('UserEmail', $request->UserEmail)->first();

        if (!$user || !Hash::check($request->UserPassword, $user->UserPassword)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        Auth::login($user);

        if ($user->UserRole == 'Pembeli') {
            $barangs = Barang::all();
            return view('welcome', compact('barangs', 'user'));
        } elseif ($user->UserRole == 'Penjual') {
            return redirect()->route('penjual.index')->with('user', $user);
        } elseif ($user->UserRole == 'Admin') {
            return redirect()->route('admin.index')->with('user', $user);
        }

        return response()->json(['error' => 'User role not recognized'], 403);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('auth.login');
    }
}