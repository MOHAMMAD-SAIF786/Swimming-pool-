<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::whereNull('parent_id')
            ->withCount('children')
            ->latest()
            ->get();

        return view('admin.services.index', compact('services'));
    }

    public function create(Request $request)
    {
        $mainServices = Service::whereNull('parent_id')->orderBy('title')->get();
        $selectedParentId = $request->query('parent_id');

        return view('admin.services.create', compact('mainServices', 'selectedParentId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'dimension'   => 'nullable|string|max:255',
            'parent_id'   => 'nullable|exists:services,id',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_2'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_3'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $gallery = [];
        foreach (['image', 'image_2', 'image_3'] as $field) {
            if ($request->hasFile($field)) {
                $gallery[] = $request->file($field)->store('services', 'public');
            }
        }

        $service = Service::create([
            'title'          => $data['title'],
            'slug'           => $this->generateUniqueSlug($data['title']),
            'dimension'      => $data['dimension'] ?? null,
            'parent_id'      => $data['parent_id'] ?? null,
            'description'    => $data['description'] ?? null,
            'image'          => $gallery[0] ?? null,
            'gallery_images' => $gallery,
        ]);

        if ($service->parent_id) {
            return redirect()
                ->route('admin.services.edit', $service->parent_id)
                ->with('success', 'Sub-category added successfully.');
        }

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Main service category created successfully.');
    }

    public function edit(Service $service)
    {
        $mainServices = Service::whereNull('parent_id')
            ->where('id', '!=', $service->id)
            ->orderBy('title')
            ->get();

        $subServices = $service->children()->latest()->get();
        $images = $this->getServiceImages($service);

        return view('admin.services.edit', compact('service', 'mainServices', 'subServices', 'images'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'dimension'   => 'nullable|string|max:255',
            'parent_id'   => 'nullable|exists:services,id',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_2'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_3'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $parentId = $data['parent_id'] ?? null;
        if (!empty($parentId) && (int) $parentId === (int) $service->id) {
            $parentId = $service->parent_id;
        }

        $existing = $this->getServiceImages($service);
        $updatedGallery = [];

        foreach (['image', 'image_2', 'image_3'] as $index => $field) {
            $currentPath = $existing[$index] ?? null;

            if ($request->hasFile($field)) {
                if ($currentPath && Storage::disk('public')->exists($currentPath)) {
                    Storage::disk('public')->delete($currentPath);
                }
                $updatedGallery[] = $request->file($field)->store('services', 'public');
            } elseif ($currentPath) {
                $updatedGallery[] = $currentPath;
            }
        }

        $payload = [
            'title'          => $data['title'],
            'dimension'      => $data['dimension'] ?? null,
            'parent_id'      => $parentId,
            'description'    => $data['description'] ?? null,
            'image'          => $updatedGallery[0] ?? null,
            'gallery_images' => $updatedGallery,
        ];

        if ($service->title !== $data['title']) {
            $payload['slug'] = $this->generateUniqueSlug($data['title'], $service->id);
        }

        $service->update($payload);

        if ($service->parent_id) {
            return redirect()
                ->route('admin.services.edit', $service->parent_id)
                ->with('success', 'Sub-category updated successfully.');
        }

        return redirect()
            ->route('admin.services.edit', $service->id)
            ->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        $parentId = $service->parent_id;

        foreach ($this->getServiceImages($service) as $imgPath) {
            if ($imgPath && Storage::disk('public')->exists($imgPath)) {
                Storage::disk('public')->delete($imgPath);
            }
        }

        $service->delete();

        if ($parentId) {
            return redirect()
                ->route('admin.services.edit', $parentId)
                ->with('success', 'Sub-category deleted.');
        }

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service deleted.');
    }

    private function getServiceImages(Service $service): array
    {
        $list = [];

        if (!empty($service->image)) {
            $list[] = $service->image;
        }

        if (is_array($service->gallery_images)) {
            foreach ($service->gallery_images as $img) {
                if (!empty($img) && !in_array($img, $list, true)) {
                    $list[] = $img;
                }
            }
        }

        return array_slice($list, 0, 3);
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'service';
        $slug = $baseSlug;
        $count = 1;

        while (
            Service::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $count++;
        }

        return $slug;
    }
}