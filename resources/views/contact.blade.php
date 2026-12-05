@extends('layouts.app')

@section('title', 'Contact Pool Builders in Ranchi | Gaurav International')
@section('meta_description', 'Contact Gaurav International in Ranchi, Jharkhand for swimming pool construction, filtration, maintenance and water treatment services across Bihar.')

@section('content')
<section id="enquiry" class="py-16 px-6 bg-white scroll-mt-24">
    <div class="container mx-auto text-center mb-12">
        <span class="text-blue-600 font-bold text-xs uppercase tracking-widest bg-blue-50 px-3 py-1 rounded-full">
            {{ $contact->badge ?? 'Get In Touch' }}
        </span>
        <h1 class="text-3xl md:text-4xl font-extrabold text-[#0b2545] mt-3 mb-2">
            {{ $contact->title ?? 'We Would Love To Hear From You' }}
        </h1>
        <p class="text-gray-600 text-sm max-w-xl mx-auto">
            {{ $contact->subtitle ?? 'Have a question about pool installation or water treatment? Reach out to us.' }}
        </p>
    </div>

    <div class="container mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Left Side: Inquiry Input Fields Form -->
        <div class="bg-gray-50 p-8 rounded-2xl border border-gray-200 shadow-sm">
            <h2 class="text-xl font-bold text-[#0b2545] mb-6">Send Us A Message</h2>
            
            @if(session('success'))
            <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-3 rounded-lg mb-4 text-sm font-semibold">
                {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Your Name</label>
                    <input type="text" name="name" class="w-full border rounded-lg p-3 text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Email Address</label>
                        <input type="email" name="email" class="w-full border rounded-lg p-3 text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Phone Number</label>
                        <input type="text" name="phone" class="w-full border rounded-lg p-3 text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-600 mb-1">Your Message</label>
                    <textarea name="message" rows="4" class="w-full border rounded-lg p-3 text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                </div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg text-sm transition">
                    Send Message
                </button>
            </form>
        </div>

        <!-- Right Side: Address, Email, Phone, Pin Code -->
        <div class="bg-gray-50 p-8 rounded-2xl border border-gray-200 shadow-sm flex flex-col justify-between">
            <div>
                <h2 class="text-xl font-bold text-[#0b2545] mb-6">Contact Information</h2>
                <div class="space-y-4 text-sm text-gray-700">
                    <!-- Office Address Box -->
                    <div class="flex items-start gap-4 p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                        <div class="w-10 h-10 bg-blue-600 text-white rounded-xl flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-[#0b2545] text-sm">Office Address & Pin Code</h3>
                            <p class="text-gray-800 text-sm mt-1 leading-relaxed font-medium">
                                {{ $contact->address ?? 'Office Address Here' }}<br>
                                <span class="font-bold text-[#0b2545]">Pin Code:</span> {{ $contact->pin_code ?? 'XXXXXX' }}
                            </p>
                        </div>
                    </div>

                    <!-- Phone Numbers Box -->
                    <div class="flex items-start gap-4 p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                        <div class="w-10 h-10 bg-blue-600 text-white rounded-xl flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-[#0b2545] text-sm">Phone Numbers</h3>
                            <p class="text-gray-800 text-sm mt-1 font-medium">{{ $contact->phone_1 ?? '+91 9876543210' }}</p>
                            @if(!empty($contact->phone_2))
                                <p class="text-gray-800 text-sm font-medium">{{ $contact->phone_2 }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Email Addresses Box -->
                    <div class="flex items-start gap-4 p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                        <div class="w-10 h-10 bg-blue-600 text-white rounded-xl flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-[#0b2545] text-sm">Email Addresses</h3>
                            <p class="text-gray-800 text-sm mt-1 font-medium">{{ $contact->email_1 ?? 'info@example.com' }}</p>
                            @if(!empty($contact->email_2))
                                <p class="text-gray-800 text-sm font-medium">{{ $contact->email_2 }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>

    <!-- Full Width Map Section at Bottom -->
    <div class="container mx-auto">
        <div class="w-full bg-gray-100 rounded-2xl overflow-hidden border border-gray-200 shadow-sm h-[400px]">
            @if(!empty($contact->map_embed_url))
                <iframe src="{{ $contact->map_embed_url }}" class="w-full h-full border-0" allowfullscreen="" loading="lazy"></iframe>
            @else
                <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">
                    Google Maps Location URL not updated yet in admin panel.
                </div>
            @endif
        </div>
    </div>
</section>
@endsection