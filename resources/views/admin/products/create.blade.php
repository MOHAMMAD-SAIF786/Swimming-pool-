@extends('admin.layout')

@section('content')
<div class="p-6 max-w-4xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            {{ $selectedParentId ? 'Add Sub-Product' : 'Add Main Product Category' }}
        </h1>
        <a href="{{ $selectedParentId ? route('admin.products.edit', $selectedParentId) : route('admin.products.index') }}"
           class="px-4 py-2 text-sm font-semibold rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">
            ← Back
        </a>
    </div>

    <form action="{{ route('admin.products.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-xl shadow border border-gray-200 p-6 space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Title</label>
                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       class="w-full border rounded-lg px-3.5 py-2.5 text-sm"
                       required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Parent Category</label>
                <select name="parent_id" class="w-full border rounded-lg px-3.5 py-2.5 text-sm bg-white">
                    <option value="">— None (Main Category) —</option>
                    @foreach($mainProducts as $main)
                        <option value="{{ $main->id }}"
                            {{ (string) old('parent_id', $selectedParentId) === (string) $main->id ? 'selected' : '' }}>
                            {{ $main->title }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
            <textarea name="description"
                      rows="4"
                      class="w-full border rounded-lg px-3.5 py-2.5 text-sm">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Image</label>
            <input type="file" name="image" accept="image/*" class="text-sm">
        </div>

        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm">
            Save
        </button>
    </form>
</div>
@endsection