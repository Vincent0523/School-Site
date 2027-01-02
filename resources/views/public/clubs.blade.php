@extends('layouts.public')

@section('title', 'Clubs & Societies')

@section('content')
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-10">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Campus Life</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">Clubs &amp; Societies</h1>
        </div>

        <p class="text-gray-700 text-lg leading-relaxed max-w-3xl mb-12">
            Student clubs and societies at {{ config('app.school.name') }} give learners the opportunity to develop leadership skills, explore interests and serve the school community.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $clubs = [
                    ['📚', 'Debate & Literary Society', 'Builds public speaking, critical thinking and writing skills.'],
                    ['🔬', 'Science & Technology Club', 'Encourages practical science, innovation and ICT skills.'],
                    ['🎭', 'Drama & Cultural Troupe', 'Celebrates Ghanaian culture through drama, dance and music.'],
                    ['🌍', 'Environmental Club', 'Promotes tree planting, sanitation and environmental awareness.'],
                    ['✝️', 'Religious Societies', 'Scripture Union, Muslim Students Association and other faith groups.'],
                    ['⚽', 'Sports & Athletics', 'Football, volleyball, athletics and other sporting activities.'],
                ];
            @endphp
            @foreach($clubs as $club)
                <div class="bg-gray-50 rounded-xl border border-gray-100 border-t-4 border-green p-6">
                    <div class="text-3xl mb-3">{{ $club[0] }}</div>
                    <h3 class="font-serif text-xl font-bold text-navy mb-2">{{ $club[1] }}</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">{{ $club[2] }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection