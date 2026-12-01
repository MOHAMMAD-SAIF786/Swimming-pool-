@extends('admin.layout')

@section('content')
<div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="mb-6 pb-4 border-b">
        <h2 class="text-xl font-bold text-gray-800">Manage Client Feedbacks</h2>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-3 rounded-lg mb-6 text-sm font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <!-- Add New Feedback Form -->
    <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 mb-8">
        <h3 class="text-lg font-bold text-[#0b2545] mb-4">Add New Feedback</h3>
        <form action="{{ route('admin.testimonials.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Client Name</label>
                    <input type="text" name="name" class="w-full border rounded-lg p-2.5 text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g. Rajesh Sharma" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Designation / Role</label>
                    <input type="text" name="designation" class="w-full border rounded-lg p-2.5 text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g. Resort Owner" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Rating (1 to 5 Stars)</label>
                    <select name="rating" class="w-full border rounded-lg p-2.5 text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="5">5 Stars (⭐⭐⭐⭐⭐)</option>
                        <option value="4">4 Stars (⭐⭐⭐⭐)</option>
                        <option value="3">3 Stars (⭐⭐⭐)</option>
                        <option value="2">2 Stars (⭐⭐)</option>
                        <option value="1">1 Star (⭐)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Client Feedback</label>
                <textarea name="feedback" rows="3" class="w-full border rounded-lg p-2.5 text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter full feedback message..." required></textarea>
            </div>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-lg text-sm transition">
                Add Feedback
            </button>
        </form>
    </div>

    <!-- Existing Feedbacks List -->
    <div>
        <h3 class="text-lg font-bold text-[#0b2545] mb-4">Existing Feedbacks</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($testimonials as $item)
            <div class="p-4 rounded-xl border border-gray-200 bg-white shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="font-bold text-gray-800">{{ $item->name }} <span class="text-xs font-normal text-gray-500">({{ $item->designation }})</span></h4>
                        <div class="text-yellow-400 text-xs">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-{{ $i <= $item->rating ? 'solid' : 'regular' }} fa-star"></i>
                            @endfor
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 italic mb-4">“{{ $item->feedback }}”</p>
                </div>
                <div class="text-right border-t pt-2">
                    <form action="{{ route('admin.testimonials.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete this feedback?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs px-3 py-1 rounded font-semibold transition">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <p class="text-xs text-gray-500 col-span-2">No feedbacks added yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection