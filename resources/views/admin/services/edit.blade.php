@extends('admin.layout')

@section('content')
@php
    $images = $images ?? [];
    $slots = [
        0 => ['name' => 'image', 'label' => 'Image 1 (Main)'],
        1 => ['name' => 'image_2', 'label' => 'Image 2'],
        2 => ['name' => 'image_3', 'label' => 'Image 3'],
    ];
@endphp

<div class="p-6 max-w-4xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Service</h1>
        <a href="{{ $service->parent_id ? route('admin.services.edit', $service->parent_id) : route('admin.services.index') }}"
           class="px-4 py-2 text-sm font-semibold rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">
            ← Back
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-800 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-800 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.services.update', $service->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-xl shadow border border-gray-200 p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Title</label>
            <input type="text"
                   name="title"
                   value="{{ old('title', $service->title) }}"
                   class="w-full border rounded-lg px-3.5 py-2.5 text-sm"
                   required>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Dimension / Capacity</label>
            <input type="text"
                   name="dimension"
                   value="{{ old('dimension', $service->dimension) }}"
                   placeholder="e.g. 9.6x6.6x4 Feet, 5000 Litres"
                   class="w-full border rounded-lg px-3.5 py-2.5 text-sm">
        </div>

        @if(isset($mainServices) && $mainServices->count() > 0)
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Parent Category (Optional)</label>
                <select name="parent_id" class="w-full border rounded-lg px-3.5 py-2.5 text-sm bg-white">
                    <option value="">-- Main Category --</option>
                    @foreach($mainServices as $main)
                        <option value="{{ $main->id }}"
                            {{ (string) old('parent_id', $service->parent_id) === (string) $main->id ? 'selected' : '' }}>
                            {{ $main->title }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Description 
            </label>
            <textarea name="description"
                      rows="8"
                      class="w-full border rounded-lg px-3.5 py-2.5 text-sm">{{ old('description', $service->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Images (Up to 3 Images)</label>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($slots as $idx => $slot)
                    @php $imgPath = $images[$idx] ?? null; @endphp
                    <div class="border border-gray-200 rounded-xl p-3 bg-gray-50 space-y-2">
                        <div class="text-xs font-semibold text-gray-600">{{ $slot['label'] }}</div>
                        @if($imgPath)
                            <img src="{{ \App\Support\Media::url($imgPath) }}"
                                 alt="{{ $slot['label'] }}"
                                 loading="lazy" decoding="async"
                                 class="w-full h-28 object-cover rounded-lg border bg-white">
                        @else
                            <div class="w-full h-28 rounded-lg border border-dashed border-gray-300 flex items-center justify-center text-xs text-gray-400 bg-white">
                                No Image
                            </div>
                        @endif
                        <input type="file" name="{{ $slot['name'] }}" accept="image/*" class="w-full text-xs">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm">
                Save Changes
            </button>
        </div>
    </form>

    @if(isset($subServices) && $subServices->count() > 0)
        <div class="mt-8 bg-white rounded-xl shadow border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Sub-Categories under {{ $service->title }}</h2>
            <div class="divide-y divide-gray-100">
                @foreach($subServices as $sub)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div class="font-medium text-gray-900">{{ $sub->title }}</div>
                        <a href="{{ route('admin.services.edit', $sub->id) }}"
                           class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-amber-100 text-amber-800 hover:bg-amber-200">
                            Edit
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection