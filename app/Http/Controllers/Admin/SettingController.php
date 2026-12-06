<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first() ?? Setting::create([
            'site_name' => 'Ready Made Swimming Pool',
            'meta_title' => 'Ready Made Swimming Pool | Pool Contractor in Ranchi',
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
        $oldFiles = [];

        // Logo Upload
        if ($request->hasFile('logo')) {
            if ($setting->logo && Str::startsWith($setting->logo, 'site-media/')) {
                $oldFiles[] = $setting->logo;
            }
            $data['logo'] = $request->file('logo')->storeAs(
                'site-media/settings',
                Str::uuid() . '_logo.' . $request->file('logo')->extension(),
                'public'
            );
        }

        // Favicon Upload
        if ($request->hasFile('favicon')) {
            if ($setting->favicon && Str::startsWith($setting->favicon, 'site-media/')) {
                $oldFiles[] = $setting->favicon;
            }
            $data['favicon'] = $request->file('favicon')->storeAs(
                'site-media/settings',
                Str::uuid() . '_favicon.' . $request->file('favicon')->extension(),
                'public'
            );
        }

        $setting->fill($data);
        $setting->save();

        foreach ($oldFiles as $oldFile) {
            Storage::disk('public')->delete($oldFile);
        }

        return redirect()->back()->with('success', 'Website branding and settings updated successfully!');
    }
}