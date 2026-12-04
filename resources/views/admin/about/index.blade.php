@extends('admin.layout')

@section('content')
<div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="flex justify-between items-center mb-6 pb-4 border-b">
        <h2 class="text-xl font-bold text-gray-800">Manage About Us Content</h2>
        <a href="{{ route('about') }}" target="_blank"
            class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-3 py-1.5 rounded transition">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Preview Page
        </a>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-3 rounded-lg mb-6 text-sm font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <!-- Single Main Form for All About & Process Headers -->
    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Who We Are Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block font-semibold text-xs uppercase tracking-wider text-gray-600 mb-1">Badge Text</label>
                <input type="text" name="badge" value="{{ old('badge', $about->badge ?? 'Who We Are') }}"
                    class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block font-semibold text-xs uppercase tracking-wider text-gray-600 mb-1">Main Heading / Title</label>
                <input type="text" name="title" value="{{ old('title', $about->title ?? '') }}"
                    class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                    required>
            </div>
        </div>

        <div>
            <label class="block font-semibold text-xs uppercase tracking-wider text-gray-600 mb-1">Paragraph 1</label>
            <textarea name="description_1" rows="3"
                class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">{{ old('description_1', $about->description_1 ?? '') }}</textarea>
        </div>

        <div>
            <label class="block font-semibold text-xs uppercase tracking-wider text-gray-600 mb-1">Paragraph 2</label>
            <textarea name="description_2" rows="3"
                class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">{{ old('description_2', $about->description_2 ?? '') }}</textarea>
        </div>

        <!-- 3 Images Section -->
        <div class="border-t border-gray-200 pt-6">
            <h3 class="text-sm font-bold text-gray-700 mb-4 uppercase tracking-wider">Layout Images Management (Right Side)</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Top Image -->
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <label class="block font-semibold text-xs mb-2 text-gray-700">Top Image (Full Width)</label>
                    <input type="file" name="image_top"
                        class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:bg-blue-50 file:text-blue-700">
                    @if(!empty($about->image_top))
                    <img src="{{ \App\Support\Media::url($about->image_top) }}"
                        loading="lazy" decoding="async" class="h-24 w-full object-cover mt-3 rounded-md border">
                    @endif
                </div>

                <!-- Bottom Left Image -->
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <label class="block font-semibold text-xs mb-2 text-gray-700">Bottom Left Image</label>
                    <input type="file" name="image_bottom_left"
                        class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:bg-blue-50 file:text-blue-700">
                    @if(!empty($about->image_bottom_left))
                    <img src="{{ \App\Support\Media::url($about->image_bottom_left) }}"
                        loading="lazy" decoding="async"
                        class="h-24 w-full object-cover mt-3 rounded-md border">
                    @endif
                </div>

                <!-- Bottom Right Image -->
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <label class="block font-semibold text-xs mb-2 text-gray-700">Bottom Right Image</label>
                    <input type="file" name="image_bottom_right"
                        class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:bg-blue-50 file:text-blue-700">
                    @if(!empty($about->image_bottom_right))
                    <img src="{{ \App\Support\Media::url($about->image_bottom_right) }}"
                        loading="lazy" decoding="async"
                        class="h-24 w-full object-cover mt-3 rounded-md border">
                    @endif
                </div>
            </div>
        </div>

        <!-- Work Process Section Headers (Inside Main Form) -->
        <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 mt-6">
            <h3 class="text-xl font-bold text-[#0b2545] mb-4">Edit Work Process Section Header</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Process Badge (e.g. How We Work)</label>
                    <input type="text" name="process_badge" value="{{ old('process_badge', $about->process_badge ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Process Title (e.g. Our Working Process)</label>
                    <input type="text" name="process_title" value="{{ old('process_title', $about->process_title ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Process Subtitle</label>
                <textarea name="process_subtitle" rows="2"
                    class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white">{{ old('process_subtitle', $about->process_subtitle ?? '') }}</textarea>
            </div>
        </div>

        <!-- Save Button for About & Process Headers -->
        <div class="pt-4 border-t">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-lg text-sm shadow transition">
                Save & Update Content
            </button>
        </div>
    </form>

    <!-- Separate Form for Adding New Process Steps (Loop Items) -->
    <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200 mt-8">
        <h3 class="text-xl font-bold text-[#0b2545] mb-4">Add Working Process Step</h3>

        <form action="{{ route('admin.process.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Step Number (e.g. 01)</label>
                    <input type="text" name="step_number"
                        class="w-full border border-gray-300 rounded-lg p-2 text-sm" required>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Step Title</label>
                    <input type="text" name="title" class="w-full border border-gray-300 rounded-lg p-2 text-sm"
                        required>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full border border-gray-300 rounded-lg p-2 text-sm"
                    required></textarea>
            </div>
            <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow hover:bg-blue-700">Add Step</button>
        </form>

        <!-- Existing Steps List with Delete Option -->
        <div class="mt-8">
            <h4 class="text-md font-bold text-gray-800 mb-3">Existing Steps</h4>
            <div class="space-y-3">
                @foreach(\App\Models\WorkProcess::all() as $step)
                <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg border border-gray-200">
                    <div>
                        <span class="font-bold text-blue-600">{{ $step->step_number }}.</span>
                        <span class="font-semibold text-gray-800">{{ $step->title }}</span>
                        <p class="text-xs text-gray-500 mt-1">{{ $step->description }}</p>
                    </div>
                    <form action="{{ route('admin.process.destroy', $step->id) }}" method="POST"
                        onsubmit="return confirm('Delete karna hai?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="bg-red-500 text-white px-3 py-1 rounded text-xs font-bold hover:bg-red-600">Delete</button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection