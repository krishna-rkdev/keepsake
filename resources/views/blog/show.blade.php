@extends('layouts.app')

@section('title', $post['title'] . ' | Keepsake Co. Journal')

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    
    <!-- Back to Journal CTA -->
    <a href="{{ route('blog.index') }}" class="text-xs font-bold text-brand-maroon hover:text-brand-gold tracking-wider uppercase flex items-center gap-1 group mb-8">
        <i data-lucide="chevron-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i> Back to Journal
    </a>

    <!-- Post Header -->
    <div class="space-y-4 text-center sm:text-left">
        <span class="bg-brand-maroon text-brand-cream text-[10px] uppercase font-bold tracking-widest px-2.5 py-1 rounded inline-block shadow-sm">
            {{ $post['category'] }}
        </span>
        <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl text-brand-maroon leading-tight">
            {{ $post['title'] }}
        </h1>
        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-3 text-xs text-brand-charcoal/50 border-b border-brand-cream-dark/30 pb-6">
            <span>Published on <strong>{{ $post['date'] }}</strong></span>
            <span>&bull;</span>
            <span>By <strong>{{ $post['author'] }}</strong></span>
        </div>
    </div>

    <!-- Main Banner Image -->
    <div class="my-10 rounded-lg overflow-hidden border border-brand-cream-dark/50 shadow-md h-96 sm:h-[450px]">
        <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="w-full h-full object-cover">
    </div>

    <!-- Post Content (Serif premium typography) -->
    <div class="prose prose-brand max-w-none text-brand-charcoal/80 space-y-6 leading-relaxed font-serif text-base sm:text-lg">
        <p class="font-bold text-brand-maroon italic">
            {{ $post['excerpt'] }}
        </p>
        <div class="w-full h-px bg-brand-cream-dark/40 my-6"></div>
        
        <!-- Render double linebreaks as custom paragraphs -->
        @foreach(explode("\n\n", $post['content']) as $para)
            <p class="font-light">{{ trim($para) }}</p>
        @endforeach
    </div>

    <!-- Recommended Articles Section (Bottom) -->
    <div class="mt-20 border-t border-brand-cream-dark/40 pt-16 space-y-8">
        <h3 class="font-serif text-2xl text-brand-maroon text-center sm:text-left">Related Reads</h3>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
            @foreach($recentPosts as $recent)
            <div class="flex items-center space-x-4 bg-white p-4 rounded-lg border border-brand-cream-dark/30 shadow-sm hover:shadow-md transition-shadow">
                <img src="{{ $recent['image'] }}" alt="{{ $recent['title'] }}" class="w-20 h-20 object-cover rounded border border-brand-cream-dark/50 shrink-0">
                <div class="space-y-1 min-w-0">
                    <span class="text-[9px] tracking-widest uppercase text-brand-gold font-bold">{{ $recent['category'] }}</span>
                    <h4 class="font-serif text-sm font-semibold text-brand-maroon leading-tight truncate">
                        <a href="{{ route('blog.show', $recent['id']) }}">{{ $recent['title'] }}</a>
                    </h4>
                    <p class="text-[11px] text-brand-charcoal/50 font-light truncate">{{ $recent['excerpt'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</article>
@endsection
