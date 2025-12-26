<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class Contact_Controller extends Controller
{
    public function store(Request $request){
        // Validate the incoming request data
         $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // Here you can handle the validated data, e.g., save it to the database or send an email
        Contact::create($request->all());
        return redirect()->route('frontend.home');
    }
}
