<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StripeTestController extends Controller
{
    public function index()
    {
        return view('stripe.test');
    }

    public function charge(Request $request)
    {
        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

        $charge = \Stripe\Charge::create([
            "amount" => 5000, // 50 USD
            "currency" => "usd",
            "source" => $request->stripeToken,
            "description" => "Test Payment",
        ]);

        return back()->with('success', 'Payment Successful! Charge ID: ' . $charge->id);
    }
}
