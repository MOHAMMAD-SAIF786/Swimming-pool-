<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::all();
        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:image,video',
            'media' => 'required|file|mimes:jpeg,png,jpg,webp,mp4,webm|max:20480',
        ]);

        $data = $request->only('title', 'subtitle', 'type', 'button_text', 'button_link');

        if ($request->hasFile('media')) {
        $file = $request->file('media');
        $fileName = time() . '.' . $file->extension();
        $folder = $request->type == 'video' ? 'uploads/banners/videos' : 'uploads/banners/images';
        
        $file->move(public_path($folder), $fileName);
        $data['image'] = $folder . '/' . $fileName; // hum 'image' column me hi file path store kar rahe hain
    }

        Banner::create($data);

        return redirect()->back()->with('success', 'Banner added successfully!');
    }

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);
        if ($banner->image && file_exists(public_path($banner->image))) {
            unlink(public_path($banner->image));
        }
        $banner->delete();

        return redirect()->back()->with('success', 'Banner deleted successfully!');
    }
}
