<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function buyNow(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login.form')->with('error', '⚠️ Please login to continue.');
        }

        // ✅ Ek product ka temporary cart session create karte hain
        $cart = [
            $request->id => [
                'product_id' => $request->id,
                'name'       => $request->name,
                'quantity'   => 1,
                'price'      => $request->price,
                'image'      => $request->image ?? null,
            ]
        ];

        session()->put('cart', $cart);

        // ✅ User ko checkout form par bhejna (name/email waghera bharne ke liye)
        return redirect()->route('checkout')->with('success', '🧾 Please fill your details to confirm order.');
    }
}
