<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class ContactController extends Controller
{
    public function sendEmail(Request $request)
    {
        $details = [
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message
        ];

        // Replace with the email address where you want to receive messages
        Mail::to('malikabubaker.151@gmail.com')->send(new ContactMail($details));

        return back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}