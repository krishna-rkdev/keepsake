@extends('layouts.app')

@section('title', 'Keepsake Co. Journal | Gifting Guides & Jewelry Care')

@section('content')
<div class="bg-brand-blush/40 py-16 border-b border-brand-cream-dark/30">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <span class="text-brand-maroon uppercase tracking-widest text-xs font-bold font-sans">The Keepsake Journal</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-brand-maroon">Gifting & Preservation</h1>
        <p class="text-sm text-brand-charcoal/60 max-w-xl mx-auto font-light leading-relaxed">Stories of heirloom traditions, professional guides to clean and organize silver or gemstones, and custom wedding return gift insights.</p>
        <div class="w-12 h-0.5 bg-brand-gold mx-auto mt-4"></div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <!-- Active blog articles list -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($blogs as $blog)
        <article class="bg-white rounded-lg overflow-hidden border border-brand-cream-dark/30 shadow-sm hover:shadow-md transition-shadow duration-300 group flex flex-col justify-between">
            <div class="relative overflow-hidden bg-brand-cream h-56">
                <img src="{{ $blog['image'] }}" alt="{{ $blog['title'] }}" class="w-full h-full object-cover group-hover:scale-102 transition-transform duration-500">
                <div class="absolute top-4 left-4">
                    <span class="bg-brand-maroon text-brand-cream text-[9px] uppercase font-bold tracking-widest px-2.5 py-1 rounded shadow-sm">{{ $blog['category'] }}</span>
                </div>
            </div>

            <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                <div class="space-y-2">
                    <div class="text-[10px] text-brand-charcoal/40 font-semibold tracking-wider">
                        {{ $blog['date'] }} &bull; By {{ $blog['author'] }}
                    </div>
                    <h3 class="font-serif text-lg sm:text-xl text-brand-maroon group-hover:text-brand-gold transition-colors leading-tight">
                        <a href="{{ route('blog.show', $blog['id']) }}">{{ $blog['title'] }}</a>
                    </h3>
                    <p class="text-xs sm:text-sm text-brand-charcoal/70 font-light leading-relaxed">
                        {{ $blog['excerpt'] }}
                    </p>
                </div>

                <div class="pt-4 border-t border-brand-cream-dark/20 flex items-center justify-between">
                    <a href="{{ route('blog.show', $blog['id']) }}" class="text-brand-maroon hover:text-brand-gold text-xs uppercase tracking-wider font-bold transition-colors inline-flex items-center gap-1 group/link">
                        Read Story <i data-lucide="arrow-right" class="w-3.5 h-3.5 group-hover/link:translate-x-0.5 transition-transform"></i>
                    </a>
                </div>
            </div>
        </article>
        @endforeach
    </div>
</div>
@endsection
