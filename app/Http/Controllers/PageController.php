<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderMail;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

class PageController extends Controller
{
    // ========== FRONTEND PAGES ==========
    public function index()
    {
        return view('index');
    }

    public function about()
    {
        return view('about');
    }

    public function shop()
    {
        // Database se sab products fetch karo
        $products = Product::all();

        // shop.blade.php ko data bhejo
        return view('shop', compact('products'));
    }

    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        return view('checkout', compact('cart'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function news()
    {
        return view('news');
    }

    public function singleNews()
    {
        return view('single-news');
    }

    public function singleProduct()
    {
        return view('single-product');
    }

    // ========== ADMIN DASHBOARD ==========
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalOrders   = Order::count();
        $totalUsers    = User::count();

        return view('admin.dashboard', compact('totalProducts', 'totalOrders', 'totalUsers'));
    }

    // ========== CART FUNCTIONS ==========
    public function addToCart(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login.form')->with('error', '⚠️ Please login first to continue.');
        }

        $cart = session()->get('cart', []);
        $productId = $request->id;

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += 1;
        } else {
            $cart[$productId] = [
                "product_id" => $request->id,
                "name" => $request->name,
                "quantity" => 1,
                "price" => $request->price,
                "image" => $request->image,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart')->with('success', '✅ Product added to cart successfully!');
    }

    public function updateCart(Request $request)
    {
        $cart = session()->get('cart', []);

        if ($request->id && $request->quantity) {
            if (isset($cart[$request->id])) {
                $cart[$request->id]['quantity'] = max(1, (int) $request->quantity);
                session()->put('cart', $cart);
            }
        }

        return redirect()->route('cart')->with('success', '🛒 Cart updated successfully!');
    }

    public function removeFromCart(Request $request)
    {
        $cart = session()->get('cart', []);

        if ($request->id && isset($cart[$request->id])) {
            unset($cart[$request->id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart')->with('success', '🗑️ Product removed successfully!');
    }

    // ========== BUY NOW ==========
    public function buyNow(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login.form')->with('error', '⚠️ Please login first to continue.');
        }

        $cart = [
            $request->id => [
                "product_id" => $request->id,
                "name" => $request->name,
                "quantity" => 1,
                "price" => $request->price,
                "image" => $request->image,
            ]
        ];

        session()->put('cart', $cart);

        return redirect()->route('checkout')->with('success', '➡️ Proceed to checkout.');
    }

    // ========== PLACE ORDER ==========
  public function placeOrder(Request $request)
{
    $cart = session('cart', []);
    $user = auth()->user();

    if (!$user) {
        return redirect()->route('login.form')->with('error', '⚠️ Please login first.');
    }

    if (empty($cart)) {
        return redirect()->route('shop')->with('error', '🛒 Your cart is empty.');
    }

    $paymentId = $request->stripeToken ?? 'N/A'; 
    $paymentStatus = $paymentId !== 'N/A' ? 'paid' : 'pending';

    foreach ($cart as $item) {
        Order::create([
            'user_id'        => $user->id,
            'product_id'     => $item['product_id'] ?? null,
            'product_name'   => $item['name'],
            'quantity'       => $item['quantity'],
            'price'          => $item['price'],
            'total'          => $item['price'] * $item['quantity'], // ✅ yahan fix hai
            'payment_id'     => $paymentId,
            'payment_status' => $paymentStatus,
            'name'           => $request->name,
            'email'          => $request->email,
            'address'        => $request->address,
            'phone'          => $request->phone,
            'note'           => $request->note,
        ]);
    }

    // ✅ Optional mail
    try {
        $orderDetails = [
            'user_name' => $user->name,
            'email'     => $user->email,
            'items'     => $cart,
            'total'     => collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']),
            'date'      => now()->format('Y-m-d H:i:s'),
        ];
        Mail::to($user->email)->send(new OrderMail($orderDetails));
        Mail::to('malikabubaker.151@gmail.com')->send(new OrderMail($orderDetails));
    } catch (\Exception $e) {
        \Log::error('Mail sending failed: ' . $e->getMessage());
    }

    session()->forget('cart');

    return redirect()->route('checkout')->with('success', '🎉 Order placed successfully!');
}

}
