@extends('admin.layout')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Manage Products</h1>
        <a href="{{ route('admin.products.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg">
            + Add Main Product Category
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-800 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b text-xs uppercase text-gray-500">
                    <th class="py-3 px-4">Image</th>
                    <th class="py-3 px-4">Category & Sub-Products</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50 align-top">
                        <td class="py-4 px-4 w-28">
                            @if($product->image)
                                <img src="{{ \App\Support\Media::url($product->image) }}"
                                     alt="{{ $product->title }}"
                                     loading="lazy" decoding="async"
                                     class="w-20 h-16 object-cover rounded-lg border">
                            @else
                                <div class="w-20 h-16 bg-gray-100 rounded-lg flex items-center justify-center text-xs text-gray-400">
                                    No Image
                                </div>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <div class="font-bold text-gray-900 text-base">
                                {{ $product->title }}
                            </div>
                            @if($product->description)
                                <p class="text-sm text-gray-600 mt-1 line-clamp-2">
                                    {{ Str::limit(strip_tags($product->description), 160) }}
                                </p>
                            @endif

                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <span class="text-xs font-medium text-blue-700 bg-blue-50 px-2.5 py-0.5 rounded-full">
                                    {{ $product->children->count() }} Sub-Products
                                </span>
                                @foreach($product->children as $sub)
                                    <span class="text-xs text-gray-600 bg-gray-100 px-2 py-0.5 rounded">
                                        {{ $sub->title }}
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="py-4 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('products.category', ['title' => $product->title]) }}"
                                   target="_blank"
                                   class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-sky-100 text-sky-800 hover:bg-sky-200">
                                    View
                                </a>

                                <a href="{{ route('admin.products.category.edit', $product->id) }}"
                                    class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-amber-100 text-amber-800  hover:bg-amber-200">
                                        Edit
                                </a>

                                <form action="{{ route('admin.products.destroy', $product->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this product category?');">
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
                        <td colspan="3" class="py-8 text-center text-gray-500 text-sm">
                            No main product categories found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection