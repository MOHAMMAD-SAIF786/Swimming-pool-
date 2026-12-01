<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AboutSection;
use App\Models\Product; // <-- Category/Service ki jagah Product
use App\Models\Banner;
use App\Models\WorkProcess;
use App\Models\Testimonial;
use App\Models\ContactSetting;
use App\Models\Inquiry;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::latest()->take(6)->get(); // Welcome page par latest products dikhane ke liye
        $banners = Banner::orderBy('type', 'desc')->get();
        $about = AboutSection::first();
        $processes = WorkProcess::all();

        return view('welcome', compact('products', 'banners', 'about', 'processes'));
    }

    public function about()
    {
        $about = AboutSection::find(1) ?? new AboutSection();
        $processes = WorkProcess::all();
        $testimonials = Testimonial::all();
        return view('about', compact('about', 'processes', 'testimonials'));
    }

    public function contact()
    {
        $contact = ContactSetting::first() ?? new ContactSetting();
        return view('contact', compact('contact'));
    }

    public function storeInquiry(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'required|string|max:20',
            'message' => 'required|string',
        ]);

        Inquiry::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'message' => $request->message,
            'source'  => $request->input('source', 'contact_page'),
        ]);

        return redirect()->back()->with('success', 'Thank you! Your inquiry has been submitted.');
    }
}