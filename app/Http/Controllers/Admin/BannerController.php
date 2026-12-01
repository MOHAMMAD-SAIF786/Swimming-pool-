<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
            'media' => 'required|file|mimes:jpeg,png,jpg,webp,mp4,webm|max:4096',
        ]);

        $data = $request->only('title', 'subtitle', 'type', 'button_text', 'button_link');

        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $folder = $request->type === 'video' ? 'site-media/banners/videos' : 'site-media/banners/images';
            $data['image'] = $file->storeAs(
                $folder,
                Str::uuid() . '.' . $file->extension(),
                'public'
            );
        }

        Banner::create($data);

        return redirect()->back()->with('success', 'Banner added successfully!');
    }

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);
        if ($banner->image && Str::startsWith($banner->image, 'site-media/')) {
            Storage::disk('public')->delete($banner->image);
        }
        $banner->delete();

        return redirect()->back()->with('success', 'Banner deleted successfully!');
    }
}
