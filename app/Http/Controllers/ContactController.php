<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Models\Contact;
use App\Models\Product;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;

class ContactController extends Controller
{
    public function index()
    {
        $products = Product::where('is_visible', true)->with(['brand', 'category'])->get();

        return Inertia::render('Contact', compact('products'));
    }

    public function submit()
    {
        request()->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'message' => 'required|string',
        ]);

        $contact = Contact::create([
            'name' => request()->name,
            'email' => request()->email,
            'phone' => request()->phone,
            'message' => request()->message,
        ]);

        Mail::to('admin@gmail.com')->queue(new ContactMail($contact));
    }
}
