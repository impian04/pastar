<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

//import Facades Storage
use Illuminate\Support\Facades\Storage;
class AdminMengelolaAkunController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() : View
    {
        $users = User::latest()->paginate(10);
        return view('admin.mengelolaakun.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() : View
    {
        return view('admin.mengelolaakun.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) : RedirectResponse
    {
        //validate form
        $request->validate([
            'UserNama'           => 'required',
            // 'UserNamaToko'       => 'required',
            'UserRole'           => 'required',
            // 'UserSellerStatus'   => 'required',
            'UserEmail'          => 'required',
            'UserPassword'       => 'required',
            'UserNomorTelepon'   => 'required',
            'UserGambar'         => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        //upload image
        $UserGambar = $request->file('UserGambar');
        $UserGambar->storeAs('public/users', $UserGambar->hashName());

        if ($request->UserRole == "Penjual")
        {
            //create user
            User::create([
                'UserNama'        => $request-> UserNama,        
                'UserNamaToko'        => $request-> UserNamaToko,        
                'UserRole'        => $request-> UserRole,        
                // 'UserSellerStatus'=> $request-> UserSellerStatus,
                'UserEmail'       => $request-> UserEmail,      
                'UserPassword'    => bcrypt($request-> UserPassword),    
                'UserNomorTelepon'      => $request-> UserNomorTelepon,      
                'UserGambar'      => $UserGambar->hashName(),
            ]);
        }
        if ($request->UserRole == "Pembeli")
        {
            //create user
            User::create([
                'UserNama'        => $request-> UserNama,        
                'UserRole'        => $request-> UserRole,        
                // 'UserSellerStatus'=> $request-> UserSellerStatus,
                'UserEmail'       => $request-> UserEmail,      
                'UserPassword'    => bcrypt($request-> UserPassword),    
                'UserNomorTelepon'      => $request-> UserNomorTelepon,      
                'UserGambar'      => $UserGambar->hashName(),
            ]);
        }
        //redirect to users route
        return redirect()->route('admin.mengelolaakun.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        //get product by ID
        $user = User::findOrFail($id);

        //render view with product
        return view('admin.mengelolaakun.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        //get product by ID
        $user = User::findOrFail($id);

        //render view with product
        return view('admin.mengelolaakun.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //validate form
        $request->validate([
            'UserNama'           => 'required',
            // 'UserNamaToko'           => 'required',
            'UserRole'           => 'required',
            // 'UserSellerStatus'   => 'required',
            'UserEmail'          => 'required',
            'UserPassword'       => 'required',
            'UserNomorTelepon'   => 'required',
            // 'UserGambar'         => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        //get product by ID
        $user = User::findOrFail($id);

        //check if image is uploaded
        if ($request->hasFile('UserGambar')) {

            //upload new image
            $UserGambar = $request->file('UserGambar');
            $UserGambar->storeAs('public/users', $UserGambar->hashName());

            //delete old image
            Storage::delete('public/users/'.$user->UserGambar);

            if ($user->UserRole == "Penjual")
            {
                //update product with new image
                $user->update([
                    'UserNama'        => $request-> UserNama,        
                    'UserNamaToko'        => $request-> UserNamaToko,        
                    'UserRole'        => $request-> UserRole,        
                    // 'UserSellerStatus'=> $request-> UserSellerStatus,
                    'UserEmail'       => $request-> UserEmail,      
                    'UserPassword'    => bcrypt($request-> UserPassword),    
                    'UserNomorTelepon'      => $request-> UserNomorTelepon,      
                    'UserGambar'      => $UserGambar->hashName(),
                ]);

            }
            else if ($user->UserRole == "Pembeli")
            {
                //update product with new image
                $user->update([
                    'UserNama'        => $request-> UserNama,        
                    // 'UserNamaToko'        => $request-> UserNamaToko,        
                    'UserRole'        => $request-> UserRole,        
                    // 'UserSellerStatus'=> $request-> UserSellerStatus,
                    'UserEmail'       => $request-> UserEmail,      
                    'UserPassword'    => bcrypt($request-> UserPassword),    
                    'UserNomorTelepon'      => $request-> UserNomorTelepon,      
                    'UserGambar'      => $UserGambar->hashName(),
                ]);

            }

        } else {

            //update product without image
            if ($user->UserRole == "Penjual")
            {
                //update product with new image
                $user->update([
                    'UserNama'        => $request-> UserNama,        
                    'UserNamaToko'        => $request-> UserNamaToko,        
                    'UserRole'        => $request-> UserRole,        
                    // 'UserSellerStatus'=> $request-> UserSellerStatus,
                    'UserEmail'       => $request-> UserEmail,      
                    'UserPassword'    => bcrypt($request-> UserPassword),    
                    'UserNomorTelepon'      => $request-> UserNomorTelepon,      
                ]);

            }
            else if ($user->UserRole == "Pembeli")
            {
                //update product with new image
                $user->update([
                    'UserNama'        => $request-> UserNama,        
                    // 'UserNamaToko'        => $request-> UserNamaToko,        
                    'UserRole'        => $request-> UserRole,        
                    // 'UserSellerStatus'=> $request-> UserSellerStatus,
                    'UserEmail'       => $request-> UserEmail,      
                    'UserPassword'    => bcrypt($request-> UserPassword),    
                    'UserNomorTelepon'      => $request-> UserNomorTelepon,      
                ]);

            }

        }
        //redirect to index
        return redirect()->route('admin.mengelolaakun.index')->with(['success' => 'Data Berhasil Diubah!']);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) : RedirectResponse
    {
        //get product by ID
        $user = User::findOrFail($id);

        //delete image
        Storage::delete('public/users/'. $user->UserGambar);

        //delete product
        $user->delete();

        //redirect to index
        return redirect()->route('admin.mengelolaakun.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}
