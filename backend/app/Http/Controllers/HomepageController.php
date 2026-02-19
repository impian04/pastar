<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

use App\Models\Barang;
use App\Models\Transaksi;
// use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
class HomepageController extends Controller
{
    public function index() : View
    {
        $user = Auth::user();
        // $barangs = Barang::latest()->paginate(10);
        $barangs = Barang::latest();
        return view('welcome', compact('barangs','user'));
    }
}
