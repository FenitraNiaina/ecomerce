<?php

// app/Http/Controllers/ContactController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

use App\Mail\ContactMail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    

    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required'
        ]);

        $email = auth()->check()
            ? auth()->user()->email
            : $request->email;

        Mail::raw(
            "Nom: {$request->name}\nEmail: {$email}\nMessage:\n{$request->message}",
            function ($message) {
                $message->to('fenitraniaina66@gmail.com')
                        ->subject('Nouveau message de contact');
            }
        );

        return back()->with('success', 'Email envoyé avec succès');
    }
}
