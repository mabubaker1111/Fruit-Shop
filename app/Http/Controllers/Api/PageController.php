<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // <-- add this


class PageController extends Controller
{
    public function shop()
    {
        // DB se sab products le lo
        $products = Product::all();

        // view ko $products bhej do
        return view('shop', compact('products'));
    }

    // ... baki methods ...
}
