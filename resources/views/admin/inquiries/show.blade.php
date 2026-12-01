@extends('admin.layout')

@section('content')
<div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100 max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6 pb-4 border-b">
        <h2 class="text-xl font-bold text-gray-800">Inquiry Details</h2>
        <a href="{{ route('admin.inquiries.index') }}" class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-3 py-1.5 rounded">
            &larr; Back to Leads
        </a>
    </div>

    <div class="space-y-4 text-sm text-gray-700">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <span class="text-xs font-semibold text-gray-400 uppercase">Sender Name</span>
                <p class="font-bold text-gray-900 text-base">{{ $inquiry->name }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold text-gray-400 uppercase">Lead Source</span>
                <p><span class="text-xs px-2.5 py-1 rounded-full font-semibold {{ $inquiry->source == 'home_page' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">{{ $inquiry->source == 'home_page' ? 'Home Form' : 'Contact Page' }}</span></p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <span class="text-xs font-semibold text-gray-400 uppercase">Email</span>
                <p class="font-medium text-gray-800">{{ $inquiry->email }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold text-gray-400 uppercase">Phone Number</span>
                <p class="font-medium text-gray-800">{{ $inquiry->phone }}</p>
            </div>
        </div>

        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase">Received Date</span>
            <p class="text-xs text-gray-500">{{ $inquiry->created_at->format('d F Y, h:i A') }}</p>
        </div>

        <div class="pt-4 border-t">
            <span class="text-xs font-semibold text-gray-400 uppercase block mb-2">Message</span>
            <div class="p-4 bg-gray-50 border rounded-xl text-gray-800 leading-relaxed text-sm whitespace-pre-line">
                {{ $inquiry->message }}
            </div>
        </div>
    </div>
</div>
@endsection