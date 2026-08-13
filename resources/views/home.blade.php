@extends('layouts.app')

@section('title', 'Keepsake Co. | Premium Handcrafted Jewelry Boxes')

@section('content')
<!-- Hero Section -->
<section class="relative text-brand-cream overflow-hidden" style="background-color: #0c0c0e;">
    <!-- Hero Background Image (soft overlay) -->
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1590548784585-645d8b7f487e?auto=format&fit=crop&q=80&w=1600')] bg-cover bg-center opacity-20 scale-105 transform transition-transform duration-[10000ms] hover:scale-100"></div>
    <div class="absolute inset-0" style="background: linear-gradient(to right, #0c0c0e 0%, rgba(12, 12, 14, 0.95) 50%, rgba(12, 12, 14, 0.6) 100%);"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative py-24 sm:py-32 md:py-40 min-h-[85vh] flex items-center">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center w-full">

            <!-- Left Side: Text Details -->
            <div class="lg:col-span-7 space-y-6">
                <span class="text-brand-gold uppercase tracking-[0.25em] text-xs sm:text-sm font-semibold inline-block border-b border-brand-gold/30 pb-2">HANDCRAFTED LUXURY</span>
                <h1 class="font-serif text-4xl sm:text-5xl md:text-6xl tracking-tight text-white leading-tight">
                    Where Memories <br class="hidden sm:inline">Find a Home.
                </h1>
                <p class="text-sm sm:text-base text-brand-cream/80 leading-relaxed font-light">
                    More than storage—our jewelry boxes are crafted to become tomorrow's family heirlooms. Lined with premium velvet, custom-carved from solid hardwoods, and built to celebrate life's most precious milestones.
                </p>
                <div class="pt-4 flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('shop') }}" class="bg-brand-gold text-brand-maroon px-8 py-3.5 text-sm font-bold uppercase tracking-wider rounded hover:bg-brand-gold-light transition-all duration-300 shadow-lg text-center hover:scale-[1.02]">
                        Explore Collection
                    </a>
                    <a href="{{ route('about') }}" class="border border-white/20 text-white hover:border-brand-gold hover:text-brand-gold px-8 py-3.5 text-sm font-bold uppercase tracking-wider rounded transition-all duration-300 text-center">
                        Our Story
                    </a>
                </div>
            </div>

            <!-- Right Side: 3D Interactive Mannequin Viewport -->
            <div class="lg:col-span-5 flex justify-center items-center w-full min-h-[460px] lg:min-h-[560px] select-none relative">

                <!-- Ambient glow behind the mannequin -->
                <div class="mannequin-ambient-glow"></div>

                <div class="hero-mannequin-container" id="mannequin-viewport">
                    <!-- Reflection sheen overlay -->
                    <div class="mannequin-reflection" id="mannequin-reflection"></div>
                    <!-- Mannequin Image -->
                    <img src="{{ asset('images/luxury_mannequin_jewelry.png') }}" alt="Premium Handcrafted Jewelry Mannequin" class="mannequin-img" id="mannequin-img">
                </div>
            </div>

        </div>
    </div>

    <!-- Embedded CSS for Mannequin and 3D Tilt Effect -->
    <style>
        .hero-mannequin-container {
            width: 440px;
            height: 440px;
            perspective: 1200px;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 2;
            cursor: grab;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.8);
            background: linear-gradient(135deg, rgba(45, 27, 30, 0.6) 0%, rgba(20, 10, 12, 0.8) 100%);
            backdrop-filter: blur(12px);
            transform-style: preserve-3d;
            transition: transform 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .hero-mannequin-container:active {
            cursor: grabbing;
        }

        .mannequin-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform-style: preserve-3d;
            transform: translateZ(20px);
            transition: transform 0.1s ease-out;
            pointer-events: none;
        }

        .mannequin-reflection {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0) 50%, rgba(0, 0, 0, 0.3) 100%);
            z-index: 3;
            pointer-events: none;
            mix-blend-mode: overlay;
            transition: background-position 0.1s ease-out;
        }

        .mannequin-ambient-glow {
            position: absolute;
            width: 520px;
            height: 520px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(201, 168, 118, 0.25) 0%, rgba(201, 168, 118, 0.04) 55%, transparent 75%);
            animation: glowPulse 6s infinite ease-in-out;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes glowPulse {
            0%, 100% {
                transform: scale(0.92);
                opacity: 0.7;
            }
            50% {
                transform: scale(1.05);
                opacity: 1;
            }
        }

        @media (max-width: 1024px) {
            .hero-mannequin-container {
                width: 360px;
                height: 360px;
            }
            .mannequin-ambient-glow {
                width: 420px;
                height: 420px;
            }
        }

        @media (max-width: 640px) {
            .hero-mannequin-container {
                width: 260px;
                height: 260px;
            }
            .mannequin-ambient-glow {
                width: 280px;
                height: 280px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-mannequin-container {
                transform: none !important;
                transition: none !important;
            }
            .mannequin-img {
                transform: none !important;
                transition: none !important;
            }
            .mannequin-reflection {
                background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, rgba(255, 255, 255, 0) 50%, rgba(0, 0, 0, 0.15) 100%) !important;
            }
            .mannequin-ambient-glow {
                animation: none !important;
            }
        }
    </style>
</section>

<!-- Brand Philosophy / Gifting Angle -->
<section class="hidden py-20 bg-brand-cream border-b border-brand-cream-dark/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-16">
            <span class="text-brand-maroon uppercase tracking-widest text-xs font-bold">The Keepsake Difference</span>
            <h2 class="font-serif text-3xl sm:text-4xl text-brand-maroon tracking-wide">A Celebration of Craft and Sentiment</h2>
            <div class="w-16 h-0.5 bg-brand-gold mx-auto my-3"></div>
            <p class="text-sm sm:text-base text-brand-charcoal/70 leading-relaxed font-light">
                Every jewelry box is hand-built by master woodcarvers and lining experts. We merge heritage woodworking techniques with soft, anti-tarnish velvet structures to preserve both your jewelry and the memories they represent.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <!-- Feature 1: Gifting & Emotion -->
            <div class="bg-white p-8 rounded-lg border border-brand-cream-dark/40 shadow-sm hover:shadow-md transition-shadow duration-300 text-center group">
                <div class="w-14 h-14 bg-brand-blush text-brand-maroon rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-brand-maroon group-hover:text-brand-cream transition-colors duration-300">
                    <i data-lucide="gift" class="w-6 h-6"></i>
                </div>
                <h3 class="font-serif text-xl text-brand-maroon font-bold mb-3">The Ultimate Gift</h3>
                <p class="text-sm text-brand-charcoal/70 leading-relaxed font-light">
                    Perfect for weddings, anniversaries, or gifting a daughter her first vanity box. A timeless gesture that stands the test of time.
                </p>
            </div>

            <!-- Feature 2: High Craftsmanship -->
            <div class="bg-white p-8 rounded-lg border border-brand-cream-dark/40 shadow-sm hover:shadow-md transition-shadow duration-300 text-center group">
                <div class="w-14 h-14 bg-brand-blush text-brand-maroon rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-brand-maroon group-hover:text-brand-cream transition-colors duration-300">
                    <i data-lucide="wrench" class="w-6 h-6"></i>
                </div>
                <h3 class="font-serif text-xl text-brand-maroon font-bold mb-3">Artisanal Craft</h3>
                <p class="text-sm text-brand-charcoal/70 leading-relaxed font-light">
                    Hand-carved from solid Oak, Teak, and Walnut woods. Sanded to perfection and finished with water-based organic sealants.
                </p>
            </div>

            <!-- Feature 3: Velvet Lining -->
            <div class="bg-white p-8 rounded-lg border border-brand-cream-dark/40 shadow-sm hover:shadow-md transition-shadow duration-300 text-center group">
                <div class="w-14 h-14 bg-brand-blush text-brand-maroon rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-brand-maroon group-hover:text-brand-cream transition-colors duration-300">
                    <i data-lucide="shield" class="w-6 h-6"></i>
                </div>
                <h3 class="font-serif text-xl text-brand-maroon font-bold mb-3">Anti-Tarnish Velvet</h3>
                <p class="text-sm text-brand-charcoal/70 leading-relaxed font-light">
                    Our plush velvet lining is treated with protective elements to shield silver and gemstones from humidity and micro-scratching.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Category Showcase Grid -->
<section class="hidden py-20 bg-brand-blush">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-4">
            <div class="space-y-2">
                <span class="text-brand-maroon uppercase tracking-widest text-xs font-bold">Curated Collections</span>
                <h2 class="font-serif text-3xl sm:text-4xl text-brand-maroon tracking-wide">Shop by Purpose & Material</h2>
            </div>
            <a href="{{ route('shop') }}" class="text-sm font-bold text-brand-maroon hover:text-brand-gold tracking-wider uppercase flex items-center gap-1.5 transition-colors group">
                View All Categories <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Category 1: Wooden Boxes -->
            <a href="{{ route('shop') }}?category=Wooden+Boxes" class="group relative h-96 rounded-lg overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&q=80&w=800')] bg-cover bg-center group-hover:scale-105 transition-transform duration-500"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-brand-cream space-y-1">
                    <span class="text-[10px] tracking-widest uppercase text-brand-gold font-bold">Solid Hardwood</span>
                    <h3 class="font-serif text-2xl">Wooden Classics</h3>
                    <p class="text-xs text-brand-cream/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 font-light">Hand-carved Oak & Walnut</p>
                </div>
            </a>

            <!-- Category 2: Velvet Organizers -->
            <a href="{{ route('shop') }}?category=Velvet-Lined+Boxes" class="group relative h-96 rounded-lg overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1601121141461-9d6647bca1ed?auto=format&fit=crop&q=80&w=800')] bg-cover bg-center group-hover:scale-105 transition-transform duration-500"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-brand-cream space-y-1">
                    <span class="text-[10px] tracking-widest uppercase text-brand-gold font-bold">Plush Velvet</span>
                    <h3 class="font-serif text-2xl">Velvet Lined</h3>
                    <p class="text-xs text-brand-cream/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 font-light">Soft dividers & rings drawers</p>
                </div>
            </a>

            <!-- Category 3: Personalized Engraved -->
            <a href="{{ route('shop') }}?category=Personalized+Boxes" class="group relative h-96 rounded-lg overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1512207724213-74d528f5f8b4?auto=format&fit=crop&q=80&w=800')] bg-cover bg-center group-hover:scale-105 transition-transform duration-500"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-brand-cream space-y-1">
                    <span class="text-[10px] tracking-widest uppercase text-brand-gold font-bold">Custom Engravings</span>
                    <h3 class="font-serif text-2xl">Personalized Gifts</h3>
                    <p class="text-xs text-brand-cream/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 font-light">Add custom name or dates</p>
                </div>
            </a>

            <!-- Category 4: Travel Cases -->
            <a href="{{ route('shop') }}?category=Travel+Cases" class="group relative h-96 rounded-lg overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1522337360788-8b13edd793be?auto=format&fit=crop&q=80&w=800')] bg-cover bg-center group-hover:scale-105 transition-transform duration-500"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-brand-cream space-y-1">
                    <span class="text-[10px] tracking-widest uppercase text-brand-gold font-bold">On the Move</span>
                    <h3 class="font-serif text-2xl">Travel cases</h3>
                    <p class="text-xs text-brand-cream/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 font-light">Compact leather zippered cases</p>
                </div>
            </a>

            <!-- Category 5: Kids Boxes -->
            <a href="{{ route('shop') }}?category=Kids%27+Boxes" class="group relative h-96 rounded-lg overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&q=80&w=800')] bg-cover bg-center group-hover:scale-105 transition-transform duration-500"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-brand-cream space-y-1">
                    <span class="text-[10px] tracking-widest uppercase text-brand-gold font-bold">Musical Ballerina</span>
                    <h3 class="font-serif text-2xl">Kids' Treasures</h3>
                    <p class="text-xs text-brand-cream/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 font-light">Whimsical wind-up music boxes</p>
                </div>
            </a>

            <!-- Category 6: Luxury Cabinets -->
            <a href="{{ route('shop') }}?category=Luxury+Boxes" class="group relative h-96 rounded-lg overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1606744824163-985d376605aa?auto=format&fit=crop&q=80&w=800')] bg-cover bg-center group-hover:scale-105 transition-transform duration-500"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-brand-cream space-y-1">
                    <span class="text-[10px] tracking-widest uppercase text-brand-gold font-bold">Premium Chests</span>
                    <h3 class="font-serif text-2xl">Luxury Cabinets</h3>
                    <p class="text-xs text-brand-cream/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 font-light">Multi-tier large drawers chests</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="hidden py-20 bg-brand-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto space-y-2 mb-12">
            <span class="text-brand-maroon uppercase tracking-widest text-xs font-bold">Signature Pieces</span>
            <h2 class="font-serif text-3xl text-brand-maroon tracking-wide">Featured Craftsmanship</h2>
            <div class="w-12 h-0.5 bg-brand-gold mx-auto mt-2"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($featured as $product)
            <div class="bg-white rounded-lg overflow-hidden border border-brand-cream-dark/30 shadow-sm hover:shadow-lg transition-all duration-300 group flex flex-col justify-between">
                <div class="relative overflow-hidden bg-brand-cream h-72">
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-4 left-4">
                        <span class="bg-brand-maroon text-brand-cream text-[10px] uppercase font-bold tracking-widest px-2.5 py-1 rounded shadow-sm">Signature</span>
                    </div>
                    <div class="absolute top-4 right-4 space-y-2">
                        <button onclick="toggleWishlistGlobal({{ $product['id'] }}, '{{ $product['name'] }}')" class="w-9 h-9 rounded-full bg-white text-brand-charcoal hover:text-brand-maroon hover:scale-105 transition-all flex items-center justify-center shadow-md">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="p-6 space-y-4 flex-grow flex flex-col justify-between">
                    <div class="space-y-1">
                        <span class="text-[10px] tracking-widest uppercase text-brand-gold font-bold">{{ $product['category'] }}</span>
                        <h3 class="font-serif text-xl text-brand-maroon group-hover:text-brand-gold transition-colors">
                            <a href="{{ route('product.show', $product['id']) }}">{{ $product['name'] }}</a>
                        </h3>
                        <div class="flex items-center space-x-1.5 text-xs text-yellow-500">
                            <div class="flex">
                                @for($i = 1; $i <= 5; $i++)
                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-current text-brand-gold"></i>
                                    @endfor
                            </div>
                            <span class="text-brand-charcoal/60">({{ $product['reviews_count'] }} reviews)</span>
                        </div>
                        <p class="text-sm text-brand-charcoal/70 line-clamp-2 font-light pt-1">{{ $product['description'] }}</p>
                    </div>

                    <div class="pt-4 border-t border-brand-cream-dark/30 flex items-center justify-between">
                        <span class="text-lg font-bold text-brand-maroon">₹{{ number_format($product['price']) }}</span>
                        <button onclick="addToCartGlobal({{ $product['id'] }}, '{{ $product['name'] }}', {{ $product['price'] }}, '{{ $product['image'] }}', 1)" class="bg-brand-maroon text-brand-cream hover:bg-brand-maroon-light px-4 py-2 rounded text-xs uppercase tracking-wider font-semibold transition-colors duration-200">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Emotional Gift Banner (Highlighting Wedlock & Memories) -->
<section class="hidden relative bg-brand-maroon py-24 text-brand-cream overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&q=80&w=1600')] bg-cover bg-center opacity-10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-6">
            <span class="text-brand-gold uppercase tracking-[0.25em] text-xs font-bold">More Than an Accessory</span>
            <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl leading-tight">An Heirloom For Your Daughters & Daughters-in-law</h2>
            <p class="text-sm sm:text-base text-brand-cream/80 leading-relaxed font-light">
                In many families, a jewelry box is the first chest of secrets passed from a mother to her daughter. It represents maturity, beauty, and safety.
                Our boxes are carved to witness and hold these beautiful milestone transitions. We customize engravings with names, wedding dates, or handwritten vows to cement those memories forever.
            </p>
            <div class="flex flex-wrap items-center gap-4 sm:gap-6 pt-2">
                <div class="flex flex-col">
                    <span class="text-2xl font-serif font-bold text-brand-gold">100%</span>
                    <span class="text-xs text-brand-cream/60">Teak & Oak Hardwood</span>
                </div>
                <div class="hidden sm:block h-8 w-px bg-brand-gold/30"></div>
                <div class="flex flex-col">
                    <span class="text-2xl font-serif font-bold text-brand-gold">Anti-Tarnish</span>
                    <span class="text-xs text-brand-cream/60">Soft Velvet Interiors</span>
                </div>
                <div class="hidden sm:block h-8 w-px bg-brand-gold/30"></div>
                <div class="flex flex-col">
                    <span class="text-2xl font-serif font-bold text-brand-gold">Customized</span>
                    <span class="text-xs text-brand-cream/60">Hand-carved monograms</span>
                </div>
            </div>
            <div class="pt-4">
                <a href="{{ route('shop') }}?category=Personalized+Boxes" class="bg-brand-gold text-brand-maroon px-8 py-3.5 text-sm font-bold uppercase tracking-wider rounded hover:bg-brand-gold-light transition-all duration-300 shadow-md inline-block">
                    Personalize Your Box
                </a>
            </div>
        </div>
        <div class="relative lg:block hidden">
            <!-- Overlay visual mockup showing craft detailing -->
            <div class="relative z-10 rounded-lg overflow-hidden border border-brand-gold/30 shadow-2xl">
                <img src="https://images.unsplash.com/photo-1590548784585-645d8b7f487e?auto=format&fit=crop&q=80&w=800" alt="Wood craftsmanship details" class="w-full h-[450px] object-cover">
            </div>
            <div class="absolute -bottom-6 -left-6 w-48 h-48 border-2 border-brand-gold rounded-lg -z-0"></div>
        </div>
    </div>
</section>

<!-- Best Sellers Grid -->
<section class="hidden py-20 bg-brand-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto space-y-2 mb-12">
            <span class="text-brand-maroon uppercase tracking-widest text-xs font-bold">Vanity Favorites</span>
            <h2 class="font-serif text-3xl text-brand-maroon tracking-wide">Our Best Sellers</h2>
            <div class="w-12 h-0.5 bg-brand-gold mx-auto mt-2"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($bestSellers as $product)
            <div class="bg-white rounded-lg overflow-hidden border border-brand-cream-dark/20 shadow-sm hover:shadow-md transition-all duration-300 group flex flex-col justify-between">
                <div class="relative overflow-hidden bg-brand-cream h-60">
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-3 left-3 flex flex-col gap-1">
                        <span class="bg-brand-gold text-brand-maroon text-[9px] uppercase font-bold tracking-widest px-2 py-0.5 rounded shadow-sm">Best Seller</span>
                    </div>
                    <div class="absolute top-3 right-3">
                        <button onclick="toggleWishlistGlobal({{ $product['id'] }}, '{{ $product['name'] }}')" class="w-8 h-8 rounded-full bg-white text-brand-charcoal hover:text-brand-maroon hover:scale-105 transition-all flex items-center justify-center shadow">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="p-5 flex-grow flex flex-col justify-between space-y-3">
                    <div class="space-y-1">
                        <span class="text-[9px] tracking-widest uppercase text-brand-charcoal/50 font-semibold">{{ $product['category'] }}</span>
                        <h3 class="font-serif text-base text-brand-maroon group-hover:text-brand-gold transition-colors truncate">
                            <a href="{{ route('product.show', $product['id']) }}">{{ $product['name'] }}</a>
                        </h3>
                        <div class="flex items-center space-x-1 text-xs text-yellow-500">
                            <div class="flex">
                                @for($i = 1; $i <= 5; $i++)
                                    <i data-lucide="star" class="w-3 h-3 fill-current text-brand-gold"></i>
                                    @endfor
                            </div>
                            <span class="text-brand-charcoal/50 text-[10px]">({{ $product['reviews_count'] }})</span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-brand-cream-dark/20 flex items-center justify-between">
                        <span class="text-sm font-bold text-brand-maroon">₹{{ number_format($product['price']) }}</span>
                        <button onclick="addToCartGlobal({{ $product['id'] }}, '{{ $product['name'] }}', {{ $product['price'] }}, '{{ $product['image'] }}', 1)" class="text-brand-maroon hover:text-brand-gold text-xs uppercase tracking-wider font-bold transition-colors">
                            + Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Interactive 3D Mannequin Showcase -->
<section class="py-24 bg-black relative border-t border-brand-cream-dark/30 overflow-hidden text-center">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-gray-900 via-black to-black opacity-80 pointer-events-none"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="space-y-4 mb-12">
            <span class="text-brand-gold uppercase tracking-[0.25em] text-xs font-bold">Experience the Craft</span>
            <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl text-brand-cream tracking-wide">360° Interactive Mannequin</h2>
            <div class="w-16 h-0.5 bg-brand-gold mx-auto mt-4"></div>
            <p class="text-brand-cream/60 max-w-2xl mx-auto font-light text-sm mt-4">
                Drag to rotate and explore every angle of our display mannequin. Scroll to zoom in on the fine details.
            </p>
        </div>

        <div class="w-full flex justify-center">
            <!-- 3D Model Viewer Container -->
            <div class="w-full max-w-4xl h-[500px] md:h-[600px] rounded-xl overflow-hidden border border-brand-cream/10 shadow-[0_0_50px_rgba(201,168,118,0.15)] bg-black/50">
                
                <!-- Script required for <model-viewer> component -->
                <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.1.1/model-viewer.min.js"></script>
                
                <!-- Replace 'src' with your actual .glb mannequin file URL -->
                <model-viewer 
                    src="https://modelviewer.dev/shared-assets/models/Astronaut.glb" 
                    alt="3D Interactive Mannequin" 
                    auto-rotate 
                    camera-controls 
                    shadow-intensity="1.5"
                    exposure="1.2"
                    camera-orbit="45deg 75deg 105%"
                    class="w-full h-full outline-none focus:outline-none"
                    style="--poster-color: transparent;">
                </model-viewer>
            </div>
        </div>
    </div>
</section>

<!-- Luxury Testimonial Carousel -->
<section class="py-24 bg-brand-blush border-t border-brand-cream-dark/30 overflow-hidden" x-data="testimonialSlider()">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative">
        <i data-lucide="quote" class="w-16 h-16 text-brand-gold/20 mx-auto mb-6"></i>

        <div class="relative min-h-[220px]">
            @foreach($testimonials as $index => $item)
            <div x-show="activeSlide === {{ $index }}" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200 absolute inset-0" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="space-y-6" x-cloak>
                <p class="font-serif text-lg sm:text-xl md:text-2xl text-brand-maroon leading-relaxed font-light italic px-4 md:px-12">
                    "{{ $item['quote'] }}"
                </p>
                <div class="space-y-1">
                    <h4 class="font-bold text-sm tracking-wider uppercase text-brand-charcoal">{{ $item['author'] }}</h4>
                    <p class="text-xs text-brand-gold-dark font-semibold">{{ $item['role'] }} &bull; {{ $item['location'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Slider Controls -->
        <div class="flex justify-center items-center space-x-3 mt-10">
            <button @click="prev()" class="w-9 h-9 rounded-full border border-brand-cream-dark hover:border-brand-maroon text-brand-charcoal hover:text-brand-maroon flex items-center justify-center transition-colors">
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
            </button>
            <div class="flex space-x-1.5">
                @foreach($testimonials as $index => $item)
                <button @click="activeSlide = {{ $index }}" class="w-2.5 h-2.5 rounded-full transition-all duration-300" :class="activeSlide === {{ $index }} ? 'bg-brand-maroon w-6' : 'bg-brand-cream-dark'"></button>
                @endforeach
            </div>
            <button @click="next()" class="w-9 h-9 rounded-full border border-brand-cream-dark hover:border-brand-maroon text-brand-charcoal hover:text-brand-maroon flex items-center justify-center transition-colors">
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </button>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const viewport = document.getElementById('mannequin-viewport');
        const img = document.getElementById('mannequin-img');
        const reflection = document.getElementById('mannequin-reflection');

        if (!viewport || !img || !reflection) return;

        // Perspective parameters
        const maxRotate = 20; // maximum rotation angle in degrees
        const imageTranslation = 25; // Z translation of image for 3D parallax layering
        
        let isMoving = false;

        function handleMove(e) {
            isMoving = true;
            const rect = viewport.getBoundingClientRect();
            
            // Normalize mouse coordinates from -1 to 1 relative to center of element
            const clientX = e.clientX || (e.touches && e.touches[0].clientX);
            const clientY = e.clientY || (e.touches && e.touches[0].clientY);
            
            if (clientX === undefined || clientY === undefined) return;

            const x = ((clientX - rect.left) / rect.width) * 2 - 1;
            const y = ((clientY - rect.top) / rect.height) * 2 - 1;
            
            // Calculate rotations
            const rotateY = x * maxRotate;
            const rotateX = -y * maxRotate; // negative so moving cursor up tilts up
            
            // Apply 3D perspective transforms
            viewport.style.transform = `rotateY(${rotateY}deg) rotateX(${rotateX}deg) scale(1.25)`;
            img.style.transform = `translateZ(${imageTranslation}px) rotateY(${-rotateY * 0.15}deg) rotateX(${-rotateX * 0.15}deg)`;
            
            // Move reflection gradient to simulate shifting light source angle
            const reflectX = 50 + (x * 30);
            const reflectY = 50 + (y * 30);
            reflection.style.background = `linear-gradient(${135 + (x * 45)}deg, rgba(255, 255, 255, 0.16) 0%, rgba(255, 255, 255, 0) 50%, rgba(0, 0, 0, 0.4) 100%)`;
            reflection.style.backgroundPosition = `${reflectX}% ${reflectY}%`;
        }

        function handleReset() {
            isMoving = false;
            viewport.style.transform = 'rotateY(0deg) rotateX(0deg) scale(1.0)';
            img.style.transform = `translateZ(20px) rotateY(0deg) rotateX(0deg)`;
            reflection.style.background = 'linear-gradient(135deg, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0) 50%, rgba(0, 0, 0, 0.3) 100%)';
        }

        // Mouse Tracking
        viewport.addEventListener('mousemove', handleMove);
        viewport.addEventListener('mouseleave', handleReset);

        // Touch Support for Mobile
        viewport.addEventListener('touchmove', handleMove, { passive: true });
        viewport.addEventListener('touchend', handleReset);
    });

    function testimonialSlider() {
        return {
            activeSlide: 0,
            totalSlides: {{ count($testimonials) }},
            init() {
                setInterval(() => {
                    this.next();
                }, 8000);
            },
            next() {
                this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                setTimeout(() => lucide.createIcons(), 50);
            },
            prev() {
                this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
                setTimeout(() => lucide.createIcons(), 50);
            }
        }
    }
</script>
@endsection