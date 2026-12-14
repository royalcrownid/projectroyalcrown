<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\DataContact;
use Illuminate\Http\Request;

class DataContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contacts = DataContact::latest()->get();
        return view('staff.contact.index', compact('contacts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.contact.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'email_contact' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'type' => 'required|in:Head Office,Branch Office',
        ]);

        DataContact::create($request->all());

        return redirect()->route('staff.contact.index')->with('success', 'Kontak berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(DataContact $contact)
    {
        return view('staff.contact.show', compact('contact'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DataContact $contact)
    {
        return view('staff.contact.edit', compact('contact'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DataContact $contact)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'email_contact' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'type' => 'required|in:Head Office,Branch Office',
        ]);

        $contact->update($request->all());

        return redirect()->route('staff.contact.index')->with('success', 'Kontak berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DataContact $contact)
    {
        $contact->delete();

        return redirect()->route('staff.contact.index')->with('success', 'Kontak berhasil dihapus.');
    }
}
