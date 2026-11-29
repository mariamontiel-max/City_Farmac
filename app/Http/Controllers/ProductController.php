<?php

namespace App\Http\Controllers;

use App\Data\ProductData;
use App\Data\CategoryData;
use App\Data\FilterData;
use App\Data\BrandData;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index', [
            'productos' => ProductData::all(),
            'categorias' => CategoryData::all(),
            'filtros' => FilterData::all(),
            'marcas' => BrandData::all(),
        ]);
    }

    public function empty()
    {
        return view('products.index', [
            'productos' => [],
            'categorias' => CategoryData::all(),
            'filtros' => FilterData::all(),
            'marcas' => BrandData::all(),
        ]);
    }

    public function show()
    {
        return view('products.show');
    }
}
