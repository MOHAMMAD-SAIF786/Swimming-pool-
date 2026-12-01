@extends('admin.layout')

@section('content')
<div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100 max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6 pb-4 border-b">
        <h2 class="text-xl font-bold text-gray-800">Add New Blog</h2>
        <a href="{{ route('admin.blogs.index') }}" class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-3 py-1.5 rounded">
            &larr; Back
        </a>
    </div>

    @if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg mb-4 text-xs">
        <ul class="list-disc pl-4 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Blog Title</label>
            <input type="text" name="title" value="{{ old('title') }}" class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Featured Image</label>
                <input type="file" name="image" class="w-full border rounded-lg p-2 text-xs bg-gray-50">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Published Date</label>
                <input type="date" name="published_date" value="{{ old('published_date', date('Y-m-d')) }}" class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Short Excerpt (For Card)</label>
            <textarea name="excerpt" rows="2" class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500"></textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Main Content (HTML Supported for Headings/Points)</label>
            <textarea name="content" rows="8" class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500 font-mono text-xs" placeholder="<h2>1. Point Heading</h2><p>Description...</p>" required></textarea>
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg text-sm transition">
            Save Blog
        </button>
    </form>
</div>
@endsection