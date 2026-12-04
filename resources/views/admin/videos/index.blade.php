@extends('admin.layout')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h2 class="text-2xl font-bold text-[#0b2545] mb-6">Manage Videos</h2>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-lg mb-6 text-xs">
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Add Video Form -->
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm h-fit">
            <h3 class="text-lg font-bold text-[#0b2545] mb-4">Add New Video</h3>
            <form action="{{ route('admin.videos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Video Title</label>
                    <input type="text" name="title" required
                        class="w-full text-xs border border-gray-300 rounded-lg p-2.5 focus:outline-none focus:border-blue-600"
                        placeholder="e.g. Swimming Pool Tour">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">YouTube URL</label>
                    <input type="url" name="youtube_url" required
                        class="w-full text-xs border border-gray-300 rounded-lg p-2.5 focus:outline-none focus:border-blue-600"
                        placeholder="https://www.youtube.com/watch?v=...">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Custom Thumbnail (Optional)</label>
                    <input type="file" name="thumbnail"
                        class="w-full text-xs border border-gray-300 rounded-lg p-2 file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
                <button type="submit"
                    class="w-full bg-[#0b2545] text-white py-2.5 rounded-lg text-xs font-semibold hover:bg-blue-900 transition">Save Video</button>
            </form>
        </div>

        <!-- Videos Listing Table -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs text-gray-600">
                        <th class="p-4 font-semibold">Thumbnail</th>
                        <th class="p-4 font-semibold">Title</th>
                        <th class="p-4 font-semibold">YouTube URL</th>
                        <th class="p-4 font-semibold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-xs">
                    @forelse($videos as $video)
                    <tr>
                        <td class="p-4">
                            @if($video->thumbnail)
                                <img src="{{ \App\Support\Media::url($video->thumbnail) }}"
                                    loading="lazy" decoding="async" class="w-12 h-8 object-cover rounded">
                            @else
                                <span class="text-gray-400">Default</span>
                            @endif
                        </td>
                        <td class="p-4 font-medium text-gray-900">{{ $video->title }}</td>
                        <td class="p-4 text-blue-600 truncate max-w-xs">
                            <a href="{{ $video->youtube_url }}" target="_blank" class="hover:underline">{{ $video->youtube_url }}</a>
                        </td>
                        <td class="p-4 text-right">
                            <form action="{{ route('admin.videos.destroy', $video->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this video?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-semibold">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-400">No videos found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4">
                {{ $videos->links() }}
            </div>
        </div>
    </div>
</div>
@endsection