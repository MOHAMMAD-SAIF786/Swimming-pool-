<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutSection;
use App\Models\WorkProcess;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AboutController extends Controller
{
    public function index()
    {
        $about = AboutSection::first() ?? new AboutSection();
        $processes = WorkProcess::all();
        $testimonials = Testimonial::all();
        return view('admin.about.index', compact('about', 'processes', 'testimonials'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'badge' => 'nullable|string',
            'title' => 'required|string',
            'description_1' => 'nullable|string',
            'description_2' => 'nullable|string',
            // Process Section Headers validation
            'process_badge' => 'nullable|string',
            'process_title' => 'nullable|string',
            'process_subtitle' => 'nullable|string',
            // Images validation
            'image_top' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_bottom_left' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_bottom_right' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'badge' => $request->input('badge'),
            'title' => $request->input('title'),
            'description_1' => $request->input('description_1'),
            'description_2' => $request->input('description_2'),
            // Process Header data mapping
            'process_badge' => $request->input('process_badge'),
            'process_title' => $request->input('process_title'),
            'process_subtitle' => $request->input('process_subtitle'),
        ];

        // Top Image
        if ($request->hasFile('image_top')) {
            $data['image_top'] = $request->file('image_top')->storeAs(
                'site-media/about',
                Str::uuid() . '_top.' . $request->file('image_top')->extension(),
                'public'
            );
        }

        // Bottom Left Image
        if ($request->hasFile('image_bottom_left')) {
            $data['image_bottom_left'] = $request->file('image_bottom_left')->storeAs(
                'site-media/about',
                Str::uuid() . '_b_left.' . $request->file('image_bottom_left')->extension(),
                'public'
            );
        }

        // Bottom Right Image
        if ($request->hasFile('image_bottom_right')) {
            $data['image_bottom_right'] = $request->file('image_bottom_right')->storeAs(
                'site-media/about',
                Str::uuid() . '_b_right.' . $request->file('image_bottom_right')->extension(),
                'public'
            );
        }

        $existing = AboutSection::find(1);
        $oldImages = [];
        foreach (['image_top', 'image_bottom_left', 'image_bottom_right'] as $imageField) {
            if (
                isset($data[$imageField]) &&
                $existing?->$imageField &&
                Str::startsWith($existing->$imageField, 'site-media/')
            ) {
                $oldImages[] = $existing->$imageField;
            }
        }

        AboutSection::updateOrCreate(['id' => 1], $data);

        foreach ($oldImages as $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->back()->with('success', 'About Us content updated successfully!');
    }

    public function storeProcess(Request $request)
    {
        $request->validate([
            'step_number' => 'required|string',
            'title' => 'required|string', // Step card ka title
            'description' => 'required|string',
        ]);

        WorkProcess::create([
            'step_number' => $request->step_number,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'New step added successfully!');
    }

    // Kisi Step ko Delete karne ke liye
    public function destroyProcess($id)
    {
        $process = WorkProcess::findOrFail($id);
        $process->delete();

        return redirect()->back()->with('success', 'Step deleted successfully!');
    }
}