@extends('admin.layout')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Manage Services</h1>
        <a href="{{ route('admin.services.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg">
            + Add Main Service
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
                    <th class="py-3 px-4">Title & Description</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($services as $service)
                    <tr class="hover:bg-gray-50 align-top">
                        <td class="py-4 px-4 w-28">
                            @if($service->image)
                                <img src="{{ \App\Support\Media::url($service->image) }}"
                                     alt="{{ $service->title }}"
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
                                {{ $service->title }}
                            </div>
                            @if($service->description)
                                <p class="text-sm text-gray-600 mt-1 line-clamp-2">
                                    {{ Str::limit(strip_tags($service->description), 160) }}
                                </p>
                            @endif
                            <span class="inline-block mt-2 text-xs font-medium text-blue-700 bg-blue-50 px-2.5 py-0.5 rounded-full">
                                {{ $service->children_count }} Sub-Categories
                            </span>
                        </td>
                        <td class="py-4 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.services.edit', $service->id) }}"
                                   class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-amber-100 text-amber-800 hover:bg-amber-200">
                                    Edit
                                </a>

                                <form action="{{ route('admin.services.destroy', $service->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this service category?');">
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
                            No main service categories found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection