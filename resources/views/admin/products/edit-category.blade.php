@extends('admin.layout')

@section('content')
<div class="p-6 space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Product Category</h1>
            <p class="text-sm text-gray-500">{{ $category->title }}</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('products.category', ['title' => $category->title]) }}"
               target="_blank"
               class="px-4 py-2 text-sm font-semibold rounded-lg bg-sky-100 text-sky-800 hover:bg-sky-200">
                View Category Page
            </a>
            <a href="{{ route('admin.products.index') }}"
               class="px-4 py-2 text-sm font-semibold rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">
                ← Back
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-lg bg-green-100 text-green-800 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Upar: Category Title & Description Edit -->
    <form action="{{ route('admin.products.category.update', $category->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-xl shadow border border-gray-200 p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Category Title</label>
            <input type="text"
                   name="title"
                   value="{{ old('title', $category->title) }}"
                   class="w-full border rounded-lg px-3.5 py-2.5 text-sm"
                   required>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Category Page Description</label>
            <textarea name="description"
                      rows="4"
                      class="w-full border rounded-lg px-3.5 py-2.5 text-sm">{{ old('description', $category->description) }}</textarea>
        </div>

        <div>
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm">
                Save Category Changes
            </button>
        </div>
    </form>

    <!-- Neeche: Is Category ke Sub-Products ki Listing -->
    <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-800">
                Sub-Products under {{ $category->title }}
            </h2>
            <a href="{{ route('admin.products.create', ['category' => $category->title]) }}"
               class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2 rounded-lg">
                + Add Sub-Product
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b text-xs uppercase text-gray-500">
                        <th class="py-3 px-4">Image</th>
                        <th class="py-3 px-4">Title & Description</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($subProducts as $sub)
                        <tr class="hover:bg-gray-50 align-top">
                            <td class="py-3.5 px-4 w-24">
                                @if($sub->image)
                                    <img src="{{ \App\Support\Media::url($sub->image) }}"
                                         alt="{{ $sub->display_title }}"
                                         loading="lazy" decoding="async"
                                         class="w-16 h-14 object-cover rounded-lg border">
                                @else
                                    <div class="w-16 h-14 bg-gray-100 rounded-lg flex items-center justify-center text-[11px] text-gray-400">
                                        No Image
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-gray-900">{{ $sub->display_title }}</div>
                                @if($sub->description)
                                    <p class="text-xs text-gray-600 mt-1 line-clamp-2">
                                        {{ Str::limit(strip_tags($sub->description), 140) }}
                                    </p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.products.edit', $sub->id) }}"
                                       class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-amber-100 text-amber-800 hover:bg-amber-200">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $sub->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this sub-product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-red-100 text-red-700 hover:bg-red-200">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-6 text-center text-gray-500 text-sm">
                                No sub-products found under this category.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection