@extends('admin.layout')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h2 class="text-2xl font-bold text-[#0b2545] mb-6">Manage Gallery</h2>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-lg mb-6 text-xs">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Upload Image Form -->
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm h-fit">
            <h3 class="text-lg font-bold text-[#0b2545] mb-4">Upload New Image</h3>
            <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Image Title (Optional)</label>
                    <input type="text" name="title" class="w-full text-xs border border-gray-300 rounded-lg p-2.5 focus:outline-none focus:border-blue-600" placeholder="e.g. Swimming Pool View">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Select Image</label>
                    <input type="file" name="image" required class="w-full text-xs border border-gray-300 rounded-lg p-2 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
                <button type="submit" class="w-full bg-[#0b2545] text-white py-2.5 rounded-lg text-xs font-semibold hover:bg-blue-900 transition">Upload Image</button>
            </form>
        </div>

        <!-- Gallery Listing Grid -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <h3 class="text-lg font-bold text-[#0b2545] mb-4">All Gallery Images</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @forelse($galleries as $item)
                <div class="relative group bg-gray-100 rounded-lg overflow-hidden border border-gray-200 aspect-square">
                    <img src="{{ \App\Support\Media::url($item->image) }}" alt="{{ $item->title }}"
                        loading="lazy" decoding="async" class="w-full h-full object-cover">
                    
                    <!-- Hover Delete Overlay -->
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center p-2">
                        <form action="{{ route('admin.gallery.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete this image?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-3 py-1.5 rounded-md text-xs font-semibold hover:bg-red-700 transition">Delete</button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-8 text-gray-400 text-xs">
                    No gallery images found.
                </div>
                @endforelse
            </div>
            
            <div class="mt-4">
                {{ $galleries->links() }}
            </div>
        </div>
    </div>
</div>
@endsection