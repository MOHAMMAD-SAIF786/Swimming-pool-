<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactSetting;

class ContactController extends Controller
{
    public function index()
    {
        $contact = ContactSetting::first() ?? new ContactSetting();
        return view('admin.contact.index', compact('contact'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'phone_1' => 'nullable|string',
            'email_1' => 'nullable|email',
            'address' => 'nullable|string',
            'map_embed_url' => 'nullable|string',
        ]);

        $data = $request->only([
            'badge', 'title', 'subtitle', 
            'phone_1', 'phone_2', 
            'email_1', 'email_2', 
            'address', 'pin_code', 'map_embed_url'
        ]);

        ContactSetting::updateOrCreate(['id' => 1], $data);

        return redirect()->back()->with('success', 'Contact Us details updated successfully!');
    }
}