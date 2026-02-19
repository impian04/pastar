<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CaraBelanjaController extends Controller
{
    public function show()
    {
        return view('carabelanja.show');
    }
}
