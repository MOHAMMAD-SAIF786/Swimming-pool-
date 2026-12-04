@extends('admin.layout')

@section('content')
<div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="flex justify-between items-center mb-6 pb-4 border-b">
        <h2 class="text-xl font-bold text-gray-800">Manage Blogs</h2>
        <a href="{{ route('admin.blogs.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-lg text-xs transition">
            + Add New Blog
        </a>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-3 rounded-lg mb-6 text-sm font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50 text-xs uppercase text-gray-700 font-semibold border-b">
                <tr>
                    <th class="p-3">#</th>
                    <th class="p-3">Image</th>
                    <th class="p-3">Title</th>
                    <th class="p-3">Published Date</th>
                    <th class="p-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($blogs as $blog)
                <tr>
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3">
                        @if($blog->image)
                            <img src="{{ \App\Support\Media::url($blog->image) }}"
                                loading="lazy" decoding="async" class="w-12 h-10 object-cover rounded-lg">
                        @else
                            <span class="text-xs text-gray-400">No Image</span>
                        @endif
                    </td>
                    <td class="p-3 text-gray-900 font-bold max-w-xs truncate">{{ $blog->title }}</td>
                    <td class="p-3 text-xs text-gray-500">{{ $blog->published_date ? \Carbon\Carbon::parse($blog->published_date)->format('d M Y') : '-' }}</td>
                    <td class="p-3 text-right space-x-2">
                        <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="text-blue-600 hover:text-blue-800 text-xs font-semibold">Edit</a>
                        <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this blog?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-semibold">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-6 text-gray-400">No blogs found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $blogs->links() }}
    </div>
</div>
@endsection