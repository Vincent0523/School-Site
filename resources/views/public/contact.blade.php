@extends('layouts.public')

@section('title', 'Contact Us')

@section('content')
    {{-- ================= CONTACT SECTION ================= --}}
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-8">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Reach Us</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">Contact Us</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">

            {{-- LEFT: contact details --}}
            <div>
                <p class="text-gray-700 text-lg leading-relaxed mb-10">
                    We welcome enquiries from prospective students, parents, alumni, and the public. Reach us through any of the channels below.
                </p>

                <div class="space-y-8">
                    {{-- ADDRESS --}}
                    <div class="flex items-start space-x-5">
                        <div class="text-3xl flex-shrink-0">📍</div>
                        <div>
                            <p class="text-navy font-bold tracking-widest text-sm uppercase mb-1">Address</p>
                            <p class="text-gray-700 leading-relaxed">
                                {{ config('app.school.name') }}<br>
                                {{ config('app.school.address') }}<br>
                                {{ config('app.school.district') }}, {{ config('app.school.region') }}, Ghana
                            </p>
                        </div>
                    </div>

                    {{-- PHONE --}}
                    <div class="flex items-start space-x-5">
                        <div class="text-3xl flex-shrink-0">📞</div>
                        <div>
                            <p class="text-navy font-bold tracking-widest text-sm uppercase mb-1">Phone</p>
                            <p class="text-gray-700">{{ config('app.school.phone') }}</p>
                        </div>
                    </div>

                    {{-- EMAIL --}}
                    <div class="flex items-start space-x-5">
                        <div class="text-3xl flex-shrink-0">✉️</div>
                        <div>
                            <p class="text-navy font-bold tracking-widest text-sm uppercase mb-1">Email</p>
                            <p class="text-gray-700">{{ config('app.school.email') }}</p>
                        </div>
                    </div>

                    {{-- P.O. BOX --}}
                    <div class="flex items-start space-x-5">
                        <div class="text-3xl flex-shrink-0">📮</div>
                        <div>
                            <p class="text-navy font-bold tracking-widest text-sm uppercase mb-1">P.O. Box</p>
                            <p class="text-gray-700">P.O. Box 31, Drobo, Bono Region</p>
                        </div>
                    </div>

                    {{-- SCHOOL HOURS --}}
                    <div class="flex items-start space-x-5">
                        <div class="text-3xl flex-shrink-0">🕒</div>
                        <div>
                            <p class="text-navy font-bold tracking-widest text-sm uppercase mb-1">School Hours</p>
                            <p class="text-gray-700">Monday – Friday: {{ config('app.school.hours') }}</p>
                        </div>
                    </div>

                    {{-- FACEBOOK --}}
                    <div class="flex items-start space-x-5">
                        <div class="text-3xl flex-shrink-0">📘</div>
                        <div>
                            <p class="text-navy font-bold tracking-widest text-sm uppercase mb-1">Facebook</p>
                            <a href="#" class="text-gray-700 hover:text-green">Follow us on Facebook</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: contact form --}}
            <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ url('/contact') }}">
                    @csrf

                    <div class="mb-5">
                        <label class="block text-navy font-bold tracking-widest text-xs uppercase mb-2">Full Name</label>
                        <input type="text" name="name" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green outline-none" placeholder="Your full name" required>
                    </div>

                    <div class="mb-5">
                        <label class="block text-navy font-bold tracking-widest text-xs uppercase mb-2">Email Address</label>
                        <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green outline-none" placeholder="your@email.com" required>
                    </div>

                    <div class="mb-5">
                        <label class="block text-navy font-bold tracking-widest text-xs uppercase mb-2">Subject</label>
                        <input type="text" name="subject" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green outline-none" placeholder="What is your message about?" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-navy font-bold tracking-widest text-xs uppercase mb-2">Message</label>
                        <textarea name="message" rows="6" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green outline-none" placeholder="Write your message here..." required></textarea>
                    </div>

                    <button type="submit" class="w-full bg-navy hover:bg-navyDark text-white font-bold py-4 rounded-lg transition">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- ================= FIND US (MAP) ================= --}}
    <section class="w-full px-10 py-16 bg-white">
        <h2 class="font-serif text-4xl font-bold text-navy mb-8">Find Us</h2>
        <div class="rounded-2xl overflow-hidden shadow-sm border border-gray-100">
            <iframe
                src="https://www.google.com/maps?q=Drobo+Senior+High+School,+Drobo,+Bono+Region,+Ghana&output=embed"
                width="100%"
                height="450"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </section>
@endsection