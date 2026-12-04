@extends('admin.layout')

@section('content')
<div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100 max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6 pb-4 border-b">
        <h2 class="text-xl font-bold text-gray-800">Edit Blog</h2>
        <a href="{{ route('admin.blogs.index') }}" class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-3 py-1.5 rounded">
            &larr; Back
        </a>
    </div>

    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Blog Title</label>
            <input type="text" name="title" value="{{ old('title', $blog->title) }}" class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Featured Image</label>
                <input type="file" name="image" class="w-full border rounded-lg p-2 text-xs bg-gray-50 mb-2">
                @if($blog->image)
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-gray-500">Current:</span>
                        <img src="{{ \App\Support\Media::url($blog->image) }}"
                            loading="lazy" decoding="async" class="w-16 h-12 object-cover rounded-lg border">
                    </div>
                @endif
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Published Date</label>
                <input type="date" name="published_date" value="{{ old('published_date', $blog->published_date) }}" class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Short Excerpt (For Card)</label>
            <textarea name="excerpt" rows="2" class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500">{{ old('excerpt', $blog->excerpt) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Main Content (HTML Supported)</label>
            <textarea name="content" rows="8" class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500 font-mono text-xs" required>{{ old('content', $blog->content) }}</textarea>
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg text-sm transition">
            Update Blog
        </button>
    </form>
</div>
@endsection