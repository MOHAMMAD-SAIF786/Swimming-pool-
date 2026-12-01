@extends('admin.layout')

@section('content')
<div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="flex justify-between items-center mb-6 pb-4 border-b">
        <h2 class="text-xl font-bold text-gray-800">Manage Contact Us & Map</h2>
        <a href="{{ route('contact') }}" target="_blank"
            class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-3 py-1.5 rounded transition">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Preview Contact Page
        </a>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-3 rounded-lg mb-6 text-sm font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.contact.update') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Section Headers -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Badge Text</label>
                <input type="text" name="badge" value="{{ old('badge', $contact->badge ?? 'Get In Touch') }}"
                    class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Main Heading / Title</label>
                <input type="text" name="title"
                    value="{{ old('title', $contact->title ?? 'We Would Love To Hear From You') }}"
                    class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500"
                    required>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Subtitle / Description</label>
            <textarea name="subtitle" rows="2"
                class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500">{{ old('subtitle', $contact->subtitle ?? '') }}</textarea>
        </div>

        <!-- Contact Info Details -->
        <div class="border-t border-gray-200 pt-6">
            <h3 class="text-sm font-bold text-gray-700 mb-4 uppercase tracking-wider">Office Contact Information</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Phone Number 1</label>
                    <input type="text" name="phone_1" value="{{ old('phone_1', $contact->phone_1 ?? '') }}"
                        class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Phone Number 2
                        (Optional)</label>
                    <input type="text" name="phone_2" value="{{ old('phone_2', $contact->phone_2 ?? '') }}"
                        class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Email Address 1</label>
                    <input type="email" name="email_1" value="{{ old('email_1', $contact->email_1 ?? '') }}"
                        class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Email Address 2
                        (Optional)</label>
                    <input type="email" name="email_2" value="{{ old('email_2', $contact->email_2 ?? '') }}"
                        class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Office Address</label>
                <textarea name="address" rows="2"
                    class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500">{{ old('address', $contact->address ?? '') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Office Address</label>
                    <textarea name="address" rows="2"
                        class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500">{{ old('address', $contact->address ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Pin Code</label>
                    <input type="text" name="pin_code" value="{{ old('pin_code', $contact->pin_code ?? '') }}"
                        class="w-full border rounded-lg p-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. 834001">
                </div>
            </div>
        </div>

        <!-- Google Maps Embed Link Section -->
        <div class="border-t border-gray-200 pt-6">
            <h3 class="text-sm font-bold text-gray-700 mb-1 uppercase tracking-wider">Google Maps Location Embed URL
            </h3>
            <p class="text-xs text-gray-500 mb-4">Google Maps par Share > Embed a map par click karke `src="..."` ke
                andar wala URL paste karein.</p>

            <textarea name="map_embed_url" rows="3"
                class="w-full border rounded-lg p-2.5 text-xs font-mono bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="https://www.google.com/maps/embed?pb=...">{{ old('map_embed_url', $contact->map_embed_url ?? '') }}</textarea>
        </div>

        <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-lg text-sm shadow transition">
            Save Contact Details
        </button>
    </form>
</div>
@endsection