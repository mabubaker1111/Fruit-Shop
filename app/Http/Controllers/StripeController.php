<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StripeController extends Controller
{
    // Checkout session create
    public function create(Request $request)
    {
        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

        // TODO: yahan apna order ka real amount calculate karna hai
        $amountCents = 14000; // = $140.00 (cents me dena hota hai)

        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Order from Fruit Shop',
                    ],
                    'unit_amount' => $amountCents,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('stripe.cancel'),
        ]);

        return redirect($session->url, 303);
    }

    // Success page
    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');
        return view('stripe.success', compact('sessionId'));
    }

    // Cancel page
    public function cancel()
    {
        return view('stripe.cancel');
    }

    // Webhook endpoint
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = env('STRIPE_WEBHOOK_SECRET');

        try {
            $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } catch (\UnexpectedValueException $e) {
            return response('Invalid payload', 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            return response('Invalid signature', 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            // 👉 Yahan aap apne order ko DB me paid mark karenge
        }

        return response('Webhook received', 200);
    }
}
