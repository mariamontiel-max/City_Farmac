<?php

namespace App\Http\Controllers;

use App\Data\ProductData;

class HomeController extends Controller
{
    public function home()
    {
        return view('home', [
            'productos' => ProductData::all(),
        ]);
    }
}
