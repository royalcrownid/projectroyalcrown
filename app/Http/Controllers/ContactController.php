<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Contact;
use App\Models\DataContact;
use App\Mail\ContactMail;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = DataContact::all();
        return view('page.contact', compact('contacts'));
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Send email to info@royalcrown.id
        Mail::to('info@royalcrown.id')->send(new ContactMail($validated));

        return back()->with('success', 'Your inquiry has been sent successfully.');
    }
}
