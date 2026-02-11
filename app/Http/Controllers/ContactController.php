<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index(){
        return view('contact',[
            "title"=>"Modern Business - Start Bootstrap Template"
        ]);
    }

    public function submit(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string'
        ]);

        Log::info('Contact Form Submission', $validated);

        return redirect()->route('contact')->with([
            'success' => 'Your message has been sent successfully!',
            'contact_data' => $validated
        ]);
    }

    public function confirmation(){
        return redirect()->route('contact');
    }
}
