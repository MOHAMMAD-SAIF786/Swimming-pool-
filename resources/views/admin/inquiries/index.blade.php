@extends('admin.layout')

@section('content')
<div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="flex justify-between items-center mb-6 pb-4 border-b">
        <h2 class="text-xl font-bold text-gray-800">Contact Leads & Inquiries</h2>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-3 rounded-lg mb-6 text-sm font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50 text-xs uppercase text-gray-700 font-semibold border-b">
                <tr>
                    <th class="p-3">#</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Contact Details</th>
                    <th class="p-3">Source</th>
                    <th class="p-3">Date</th>
                    <th class="p-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($inquiries as $item)
                <tr class="{{ $item->is_read ? 'bg-white' : 'bg-blue-50/40 font-medium' }}">
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3 text-gray-900 font-bold">{{ $item->name }}</td>
                    <td class="p-3">
                        <div class="text-xs text-gray-800">{{ $item->phone }}</div>
                        <div class="text-xs text-gray-500">{{ $item->email }}</div>
                    </td>
                    <td class="p-3">
                        <span class="text-xs px-2.5 py-1 rounded-full font-semibold {{ $item->source == 'home_page' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ $item->source == 'home_page' ? 'Home Form' : 'Contact Page' }}
                        </span>
                    </td>
                    <td class="p-3 text-xs text-gray-500">{{ $item->created_at->format('d M Y, h:i A') }}</td>
                    <td class="p-3 text-right space-x-2">
                        <a href="{{ route('admin.inquiries.show', $item->id) }}" class="text-blue-600 hover:text-blue-800 text-xs font-semibold">
                            View Message
                        </a>
                        <form action="{{ route('admin.inquiries.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this lead?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-semibold">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-6 text-gray-400">No leads received yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $inquiries->links() }}
    </div>
</div>
@endsection