@extends('admin.layout')

@section('content')
<div class="max-w-4xl">
    <div class="flex items-center justify-between mb-6 bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
        <h2 class="text-xl font-bold text-gray-800">Web Control & Branding Settings</h2>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <h3 class="text-sm font-bold text-blue-600 uppercase tracking-wider border-b pb-2">Website Identity & SEO</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Website Name</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $setting->site_name) }}"
                        class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:border-blue-600 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $setting->meta_title) }}"
                        class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:border-blue-600 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Website Logo</label>
                    <input type="file" name="logo" accept="image/*" class="w-full px-3 py-2 border rounded-lg text-sm bg-gray-50">
                    @if($setting->logo)
                        <img src="{{ \App\Support\Media::url($setting->logo) }}" alt="Logo"
                            loading="lazy" decoding="async" class="h-10 mt-2 object-contain">
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Favicon</label>
                    <input type="file" name="favicon" accept="image/*" class="w-full px-3 py-2 border rounded-lg text-sm bg-gray-50">
                    @if($setting->favicon)
                        <img src="{{ \App\Support\Media::url($setting->favicon) }}" alt="Favicon"
                            loading="lazy" decoding="async" class="h-8 mt-2 object-contain">
                    @endif
                </div>
            </div>

            <h3 class="text-sm font-bold text-blue-600 uppercase tracking-wider border-b pb-2 pt-4">Contact Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Primary Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}"
                        class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:border-blue-600 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Alternate Phone Number</label>
                    <input type="text" name="phone_alternate" value="{{ old('phone_alternate', $setting->phone_alternate) }}"
                        class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:border-blue-600 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $setting->email) }}"
                        class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:border-blue-600 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">WhatsApp Number</label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp', $setting->whatsapp) }}"
                        class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:border-blue-600 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Office Address</label>
                <textarea name="address" rows="2"
                    class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:border-blue-600 text-sm">{{ old('address', $setting->address) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Footer About Description</label>
                <textarea name="footer_about" rows="2"
                    class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:border-blue-600 text-sm">{{ old('footer_about', $setting->footer_about) }}</textarea>
            </div>

            <h3 class="text-sm font-bold text-blue-600 uppercase tracking-wider border-b pb-2 pt-4">Follow Us (Social Media Links)</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Facebook URL</label>
                    <input type="url" name="facebook" value="{{ old('facebook', $setting->facebook) }}"
                        class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:border-blue-600 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Instagram URL</label>
                    <input type="url" name="instagram" value="{{ old('instagram', $setting->instagram) }}"
                        class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:border-blue-600 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">YouTube URL</label>
                    <input type="url" name="youtube" value="{{ old('youtube', $setting->youtube) }}"
                        class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:border-blue-600 text-sm">
                </div>
            </div>

            <div class="pt-4">
                <button type="submit"
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs uppercase tracking-wider rounded-lg shadow transition">
                    Update Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection