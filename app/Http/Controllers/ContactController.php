<?php

namespace App\Http\Controllers;

use App\Models\contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //show
    public function index()
    {
        //afficher l
        $contacts = Contact::all();
        return view('contacts.index', compact('contacts'));
    }

    /**
     * Show the form for creating a new resource.
     */
     // creation
    public function create()
    {
        return view('contacts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
            // sauvgarder
    public function store(Request $request)
    {
        //make it importat
         $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'phone' => ['required', 'regex:/^[0-9+\-\s()]+$/', 'min:10', 'max:20'],
    ]);
        Contact::create($request->all());
        return redirect('/contacts');
    }

    /**
     * Display the specified resource.
     */
    public function show(contact $contact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
        //editer
    public function edit(contact $contact)
    {
        return view('contacts.edit', compact('contact'));


    }

    /**
     * Update the specified resource in storage.
     */
      // faire mise a jour
    public function update(Request $request, contact $contact)
    {
            $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'phone' => ['required', 'regex:/^[0-9+\-\s()]+$/', 'min:10', 'max:20'],
    ]);
        $contact->update($request->all());

            return redirect('/contacts');
    }

    /**
     * Remove the specified resource from storage.
     */

        //delete
    public function destroy(contact $contact)
    {
        $contact->delete();
        return redirect('/contacts');
    }
}
