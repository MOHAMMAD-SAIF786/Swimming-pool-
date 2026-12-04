@extends('admin.layout')

@section('content')
<div class="p-6 max-w-4xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Sub-Product</h1>
            <p class="text-sm text-gray-500">{{ $displayTitle }}</p>
        </div>

        <a href="{{ $category ? route('admin.products.category.edit', $category->id) : route('admin.products.index') }}"
           class="px-4 py-2 text-sm font-semibold rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">
            ← Back
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-800 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-xl shadow border border-gray-200 p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            @if($product->image)
                <img src="{{ \App\Support\Media::url($product->image) }}"
                     alt="{{ $displayTitle }}"
                     loading="lazy" decoding="async"
                     class="w-28 h-20 object-cover rounded-lg border">
            @endif
            <div class="flex-1">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Image</label>
                <input type="file" name="image" accept="image/*" class="text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Title</label>
            <input type="text"
                   name="title"
                   value="{{ old('title', $displayTitle) }}"
                   class="w-full border rounded-lg px-3.5 py-2.5 text-sm"
                   required>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
            <textarea name="description"
                      rows="6"
                      class="w-full border rounded-lg px-3.5 py-2.5 text-sm">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection