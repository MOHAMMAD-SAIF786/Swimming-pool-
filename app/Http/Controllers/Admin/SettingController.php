<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first() ?? Setting::create([
            'site_name' => 'Swimming Pool & Water Solutions',
            'meta_title' => 'Swimming Pool Construction & Maintenance',
            'phone' => '+91 98765 43210',
            'email' => 'info@swimmingpool.com',
            'address' => 'Ranchi, India',
            'whatsapp' => '+919876543210'
        ]);

        return view('admin.settings', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::first() ?? new Setting();

        $data = $request->only(
            'site_name', 'meta_title', 'footer_about', 'phone', 'phone_alternate',
            'email', 'address', 'whatsapp', 'facebook', 'instagram', 'youtube'
        );

        // Logo Upload
        if ($request->hasFile('logo')) {
            if ($setting->logo && file_exists(public_path($setting->logo))) {
                unlink(public_path($setting->logo));
            }
            $logoName = time() . '_logo.' . $request->logo->extension();
            $request->logo->move(public_path('uploads/settings'), $logoName);
            $data['logo'] = 'uploads/settings/' . $logoName;
        }

        // Favicon Upload
        if ($request->hasFile('favicon')) {
            if ($setting->favicon && file_exists(public_path($setting->favicon))) {
                unlink(public_path($setting->favicon));
            }
            $faviconName = time() . '_favicon.' . $request->favicon->extension();
            $request->favicon->move(public_path('uploads/settings'), $faviconName);
            $data['favicon'] = 'uploads/settings/' . $faviconName;
        }

        $setting->fill($data);
        $setting->save();

        return redirect()->back()->with('success', 'Website branding and settings updated successfully!');
    }
}