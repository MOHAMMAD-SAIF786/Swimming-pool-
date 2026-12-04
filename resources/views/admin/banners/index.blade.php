@extends('admin.layout')

@section('content')
<div class="max-w-6xl">
    <div class="flex items-center justify-between mb-6 bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
        <h2 class="text-xl font-bold text-gray-800">Manage Banners</h2>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Add Banner Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
        <h3 class="text-sm font-bold text-blue-600 uppercase tracking-wider mb-4">Add New Banner</h3>
        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Title</label>
                    <input type="text" name="title" class="w-full px-4 py-2 border rounded-lg text-sm focus:outline-none focus:border-blue-600" placeholder="e.g. Best Swimming Pool Services">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Subtitle</label>
                    <input type="text" name="subtitle" class="w-full px-4 py-2 border rounded-lg text-sm focus:outline-none focus:border-blue-600" placeholder="e.g. Construction & Maintenance">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Banner Type</label>
                    <select name="type" class="w-full px-4 py-2 border rounded-lg text-sm bg-white focus:outline-none focus:border-blue-600">
                        <option value="image">Image Banner</option>
                        <option value="video">Video Banner</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Upload File (Image or Video)</label>
                    <input type="file" name="media" accept="image/*,video/mp4,video/webm" required class="w-full px-3 py-1.5 border rounded-lg text-sm bg-gray-50">
                </div>
            </div>

            <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs uppercase tracking-wider rounded-lg shadow transition">
                Upload Banner
            </button>
        </form>
    </div>

    <!-- Banners List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-4 border-b border-gray-200">
            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider">All Banners</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b">
                        <th class="p-4">Image</th>
                        <th class="p-4">Title / Subtitle</th>
                        <th class="p-4">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    @forelse($banners as $banner)
                    <tr>
                        <td class="p-4">
                            @if($banner->type == 'video')
                                <video class="h-16 w-28 object-cover rounded shadow-sm" muted preload="none">
                                    <source src="{{ \App\Support\Media::url($banner->image) }}" type="video/mp4">
                                </video>
                                <span class="text-[10px] bg-blue-100 text-blue-600 px-1.5 py-0.5 rounded font-bold uppercase block mt-1">Video</span>
                            @else
                                <img src="{{ \App\Support\Media::url($banner->image) }}"
                                    loading="lazy" decoding="async"
                                    class="h-16 w-28 object-cover rounded shadow-sm">
                                <span class="text-[10px] bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded font-bold uppercase block mt-1">Image</span>
                            @endif
                        </td>
                        <td class="p-4">
                            <p class="font-bold text-gray-800">{{ $banner->title ?? 'N/A' }}</p>
                            <p class="text-gray-500 text-xs">{{ $banner->subtitle ?? '' }}</p>
                        </td>
                        <td class="p-4">
                            <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded text-xs font-bold transition">
                                    <i class="fa-solid fa-trash mr-1"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="p-6 text-center text-gray-500">No banners uploaded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection