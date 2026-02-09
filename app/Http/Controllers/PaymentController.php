<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Charge;
use App\Models\Order;

class PaymentController extends Controller
{
    public function processPayment(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        // 🧮 Total calculate karo cart ke basis par
        $cart = session('cart', []);
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // Total amount ko Stripe ke format me convert karo (cents me)
        $amount = ($subtotal + 10) * 100; // +10 shipping charges

        try {
            // 💳 Stripe Payment Create
            $charge = Charge::create([
                'amount' => $amount,
                'currency' => 'usd',
                'description' => 'Order Payment',
                'source' => $request->stripeToken,
            ]);

            // 🧾 Multiple products ko save karne ke liye loop
            foreach ($cart as $item) {
                $order = new Order();
                $order->name = $request->name;
                $order->email = $request->email;
                $order->address = $request->address;
                $order->phone = $request->phone;
                $order->note = $request->note;
                $order->product_name = $item['name'];      // ✅ Add product name
                $order->quantity = $item['quantity'];      // ✅ Add quantity
                $order->price = $item['price'];            // ✅ Add price
                $order->total = $item['price'] * $item['quantity']; // ✅ total
                $order->total_amount = $subtotal + 10;
                $order->payment_status = 'Paid';
                $order->payment_id = $charge->id;
                $order->save();
            }

            // 🛒 Cart khali karo
            session()->forget('cart');

            return redirect()->route('home')->with('success', '✅ Payment Successful! Your order has been placed.');
        } catch (\Exception $e) {
            return back()->with('error', '❌ Payment Failed: ' . $e->getMessage());
        }
    }
}
