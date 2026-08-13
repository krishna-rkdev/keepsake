<!DOCTYPE html>
<html lang="en" class="h-full bg-brand-cream">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Keepsake Co. | Premium Handcrafted Jewelry Boxes')</title>
    <meta name="description" content="@yield('meta_description', 'Discover handcrafted, velvet-lined, and engraved premium jewelry boxes. Perfect heirloom gifts, wedding favors, and elegant organizers.')">
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FontAwesome for fallback & Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- AlpineJS for easy micro-interactions -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        
        /* Global Dark Theme Overrides */
        html {
            background-color: #0c0c0e !important;
        }
        body {
            background-color: #0c0c0e !important;
            color: #FAF5EF !important;
        }
        .bg-white {
            background-color: #121215 !important;
        }
        .bg-brand-cream {
            background-color: #0c0c0e !important;
        }
        .bg-brand-blush {
            background-color: #101012 !important;
        }
        .bg-brand-cream-dark {
            background-color: #16161a !important;
        }
        
        /* Typography overrides */
        h1, h2, h3, h4, h5, h6 {
            color: #ffffff !important;
        }
        p, span:not(.bg-brand-gold):not(.bg-brand-maroon) {
            color: rgba(250, 245, 239, 0.75);
        }
        
        /* Text Color Adaptations */
        .text-brand-charcoal,
        .text-brand-charcoal\/80,
        .text-brand-charcoal\/70,
        .text-brand-charcoal\/60,
        .text-brand-charcoal\/50 {
            color: rgba(250, 245, 239, 0.8) !important;
        }
        .text-gray-900, .text-gray-800, .text-gray-700, .text-gray-600 {
            color: #FAF5EF !important;
        }
        .text-gray-500, .text-gray-400 {
            color: rgba(250, 245, 239, 0.6) !important;
        }
        
        /* Border Adaptations */
        .border-brand-cream-dark\/20,
        .border-brand-cream-dark\/30,
        .border-brand-cream-dark\/40,
        .border-brand-cream-dark\/50,
        .border-brand-cream-dark,
        .border-gray-200,
        .border-gray-100 {
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        
        /* Input & Controls */
        input, select, textarea {
            background-color: rgba(255, 255, 255, 0.05) !important;
            color: #FAF5EF !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
        }
        
        /* Headers & Dropdowns */
        .glassmorphism {
            background: rgba(12, 12, 14, 0.85) !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .glassmorphism nav a {
            color: rgba(250, 245, 239, 0.75) !important;
        }
        .glassmorphism nav a:hover,
        .glassmorphism nav a.text-brand-maroon {
            color: #C5A880 !important; /* Gold on hover/active */
            border-color: #C5A880 !important;
        }
        .glassmorphism .text-brand-maroon {
            color: #FAF5EF !important;
        }
        .glassmorphism button, 
        .glassmorphism a {
            color: #FAF5EF !important;
        }
        .glassmorphism a:hover {
            color: #C5A880 !important;
        }
        
        /* Mobile menu & search popups */
        .bg-brand-cream.shadow-2xl,
        .bg-brand-cream.shadow-xl {
            background-color: #0c0c0e !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
        }
        .bg-white.shadow-inner {
            background-color: #121215 !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        
        /* Specific page adjustments */
        .text-brand-maroon:not(a):not(button):not(span) {
            color: #C5A880 !important;
        }
    </style>
</head>
<body class="h-full font-sans text-brand-charcoal flex flex-col selection:bg-brand-maroon/10 selection:text-brand-maroon" x-data="globalStore()">



    <!-- Main Navigation Header -->
    <header class="sticky top-0 z-40 w-full border-b border-brand-cream-dark/50 glassmorphism transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-20 items-center justify-between">
                
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex flex-col items-center group">
                        <span class="font-serif text-xl md:text-2xl tracking-widest uppercase text-brand-maroon font-bold group-hover:text-brand-gold transition-colors duration-300 leading-none">BL JEWELLERY BOX</span>
                        <span class="text-[11px] md:text-xs tracking-[0.2em] text-brand-gold uppercase mt-1 font-bold">&amp; Display Manufacturer</span>
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <nav class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-sm font-semibold tracking-wider uppercase {{ Route::is('home') ? 'text-brand-maroon border-b-2 border-brand-gold' : 'text-brand-charcoal/70 hover:text-brand-maroon hover:border-b-2 hover:border-brand-gold/50' }} py-2 transition-all duration-200">Home</a>
                    <a href="{{ route('shop') }}" class="text-sm font-semibold tracking-wider uppercase {{ Route::is('shop') ? 'text-brand-maroon border-b-2 border-brand-gold' : 'text-brand-charcoal/70 hover:text-brand-maroon hover:border-b-2 hover:border-brand-gold/50' }} py-2 transition-all duration-200">Shop All</a>
                    <a href="{{ route('about') }}" class="text-sm font-semibold tracking-wider uppercase {{ Route::is('about') ? 'text-brand-maroon border-b-2 border-brand-gold' : 'text-brand-charcoal/70 hover:text-brand-maroon hover:border-b-2 hover:border-brand-gold/50' }} py-2 transition-all duration-200">Our Craft</a>
                    <a href="{{ route('blog.index') }}" class="text-sm font-semibold tracking-wider uppercase {{ Route::is('blog.index') || Route::is('blog.show') ? 'text-brand-maroon border-b-2 border-brand-gold' : 'text-brand-charcoal/70 hover:text-brand-maroon hover:border-b-2 hover:border-brand-gold/50' }} py-2 transition-all duration-200">Journal</a>
                    <a href="{{ route('contact') }}" class="text-sm font-semibold tracking-wider uppercase {{ Route::is('contact') ? 'text-brand-maroon border-b-2 border-brand-gold' : 'text-brand-charcoal/70 hover:text-brand-maroon hover:border-b-2 hover:border-brand-gold/50' }} py-2 transition-all duration-200">Contact</a>
                </nav>

                <!-- Header Actions (Cart, Wishlist, Search) -->
                <div class="flex items-center space-x-5">
                    
                    <!-- Search Bar Toggle -->
                    <button @click="searchOpen = !searchOpen" class="text-brand-charcoal hover:text-brand-maroon transition-colors duration-200 relative p-1" aria-label="Search">
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </button>

                    <!-- Wishlist Link -->
                    <a href="#" class="text-brand-charcoal hover:text-brand-maroon transition-colors duration-200 relative p-1" aria-label="Wishlist">
                        <i data-lucide="heart" class="w-5 h-5"></i>
                        <span class="absolute -top-1 -right-1 bg-brand-gold text-brand-maroon text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center border border-white" x-text="wishlistCount" x-show="wishlistCount > 0"></span>
                    </a>

                    <!-- Shopping Cart Link -->
                    <a href="{{ route('cart') }}" class="text-brand-charcoal hover:text-brand-maroon transition-colors duration-200 relative p-1" aria-label="Shopping Cart">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                        <span class="absolute -top-1 -right-1 bg-brand-maroon text-brand-cream text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center border border-white" x-text="cartCount" x-show="cartCount > 0"></span>
                    </a>

                    <!-- Mobile Menu Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-brand-charcoal hover:text-brand-maroon transition-colors duration-200 p-1" aria-label="Toggle Menu">
                        <i data-lucide="menu" class="w-6 h-6" x-show="!mobileMenuOpen"></i>
                        <i data-lucide="x" class="w-6 h-6" x-show="mobileMenuOpen" x-cloak></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Inline Slide Down Search Drawer -->
        <div x-show="searchOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="border-t border-brand-cream-dark/50 bg-white shadow-inner absolute left-0 right-0 py-4 px-4 sm:px-6 lg:px-8 z-30" x-cloak>
            <form action="{{ route('shop') }}" method="GET" class="max-w-3xl mx-auto flex items-center">
                <i data-lucide="search" class="w-5 h-5 text-gray-400 mr-3"></i>
                <input type="text" name="q" placeholder="Search for luxury boxes, materials, engravings..." class="w-full bg-transparent border-0 outline-none text-base text-brand-charcoal placeholder-gray-400 focus:ring-0">
                <button type="submit" class="bg-brand-maroon text-brand-cream px-5 py-2 rounded text-sm uppercase tracking-wider font-semibold hover:bg-brand-maroon-light transition-colors duration-200 ml-4">Search</button>
            </form>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <div x-show="mobileMenuOpen" class="md:hidden fixed inset-0 z-50 overflow-hidden" x-cloak>
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="mobileMenuOpen = false"></div>
        <div class="absolute inset-y-0 right-0 max-w-xs w-full bg-brand-cream shadow-2xl flex flex-col justify-between py-6 px-6 border-l border-brand-cream-dark">
            <div>
                <div class="flex items-center justify-between pb-6 border-b border-brand-cream-dark">
                    <div class="flex flex-col">
                        <span class="font-serif text-base tracking-wider uppercase text-brand-maroon font-bold leading-none">BL JEWELLERY BOX</span>
                        <span class="text-[11px] tracking-[0.2em] text-brand-gold uppercase mt-1 font-bold">&amp; Display Manufacturer</span>
                    </div>
                    <button @click="mobileMenuOpen = false" class="text-brand-charcoal hover:text-brand-maroon">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>
                <nav class="mt-6 flex flex-col space-y-4">
                    <a href="{{ route('home') }}" class="text-base font-semibold uppercase tracking-wider text-brand-charcoal hover:text-brand-maroon py-2 border-b border-brand-cream-dark/30">Home</a>
                    <a href="{{ route('shop') }}" class="text-base font-semibold uppercase tracking-wider text-brand-charcoal hover:text-brand-maroon py-2 border-b border-brand-cream-dark/30">Shop All</a>
                    <a href="{{ route('about') }}" class="text-base font-semibold uppercase tracking-wider text-brand-charcoal hover:text-brand-maroon py-2 border-b border-brand-cream-dark/30">Our Craft</a>
                    <a href="{{ route('blog.index') }}" class="text-base font-semibold uppercase tracking-wider text-brand-charcoal hover:text-brand-maroon py-2 border-b border-brand-cream-dark/30">Journal</a>
                    <a href="{{ route('contact') }}" class="text-base font-semibold uppercase tracking-wider text-brand-charcoal hover:text-brand-maroon py-2">Contact</a>
                </nav>
            </div>
            
            <div class="border-t border-brand-cream-dark pt-6 text-center">
                <p class="text-xs text-brand-charcoal/60">Crafted with care, designed for life.</p>
                <div class="flex justify-center space-x-4 mt-3">
                    <a href="#" class="text-brand-charcoal/60 hover:text-brand-maroon"><i data-lucide="instagram" class="w-5 h-5"></i></a>
                    <a href="#" class="text-brand-charcoal/60 hover:text-brand-maroon"><i data-lucide="facebook" class="w-5 h-5"></i></a>
                    <a href="#" class="text-brand-charcoal/60 hover:text-brand-maroon"><i data-lucide="pin" class="w-5 h-5"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- WhatsApp Floating Action Button -->
    <a href="https://wa.me/919999999999?text=Hello!%20I%20am%20interested%20in%20your%20handcrafted%20jewelry%20boxes." target="_blank" rel="noopener noreferrer" class="fixed bottom-6 right-6 z-40 bg-[#25D366] text-white p-3.5 rounded-full shadow-xl hover:bg-[#20ba5a] hover:scale-105 transition-all duration-300 group flex items-center justify-center" aria-label="Chat on WhatsApp">
        <i data-lucide="phone" class="w-6 h-6 mr-0 group-hover:mr-2 transition-all duration-300 hidden group-hover:block"></i>
        <span class="text-sm font-semibold tracking-wide hidden group-hover:block transition-all duration-300 mr-1">Chat Support</span>
        <!-- custom inline SVG for whatsapp layout since we need a pretty speech icon or similar -->
        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.746.953 3.71 1.458 5.706 1.463h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>

    <!-- Footer Area -->
    <footer class="bg-[#1C1215] text-brand-cream pt-16 pb-8 border-t border-brand-maroon/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 pb-12 border-b border-brand-cream/10">
                
                <!-- Brand Profile -->
                <div class="space-y-4">
                    <div class="flex flex-col">
                        <span class="font-serif text-xl tracking-widest uppercase text-brand-gold font-bold leading-none">BL JEWELLERY BOX</span>
                        <span class="text-xs tracking-[0.2em] uppercase text-brand-cream/60 font-bold mt-1">&amp; Display Manufacturer</span>
                    </div>
                    <p class="text-sm text-brand-cream/70 leading-relaxed font-light">
                        Handcrafting luxury organizers and storage boxes. Designed to preserve the beauty of your heirloom jewelry and capture life’s milestone memories.
                    </p>
                    <div class="flex space-x-4 pt-2">
                        <a href="#" class="text-brand-cream/70 hover:text-brand-gold transition-colors duration-200"><i data-lucide="instagram" class="w-5 h-5"></i></a>
                        <a href="#" class="text-brand-cream/70 hover:text-brand-gold transition-colors duration-200"><i data-lucide="facebook" class="w-5 h-5"></i></a>
                        <a href="#" class="text-brand-cream/70 hover:text-brand-gold transition-colors duration-200"><i data-lucide="twitter" class="w-5 h-5"></i></a>
                    </div>
                </div>

                <!-- Navigation Columns -->
                <div class="space-y-4">
                    <h3 class="text-sm font-semibold tracking-widest uppercase text-brand-gold">Discover</h3>
                    <ul class="space-y-2 text-sm text-brand-cream/70 font-light">
                        <li><a href="{{ route('shop') }}?category=Wooden+Boxes" class="hover:text-brand-gold transition-colors">Wooden Jewelry Boxes</a></li>
                        <li><a href="{{ route('shop') }}?category=Velvet-Lined+Boxes" class="hover:text-brand-gold transition-colors">Velvet Organizers</a></li>
                        <li><a href="{{ route('shop') }}?category=Personalized+Boxes" class="hover:text-brand-gold transition-colors">Engraved Keepsakes</a></li>
                        <li><a href="{{ route('shop') }}?category=Travel+Cases" class="hover:text-brand-gold transition-colors">Travel Cases</a></li>
                    </ul>
                </div>

                <div class="space-y-4">
                    <h3 class="text-sm font-semibold tracking-widest uppercase text-brand-gold">Company</h3>
                    <ul class="space-y-2 text-sm text-brand-cream/70 font-light">
                        <li><a href="{{ route('about') }}" class="hover:text-brand-gold transition-colors">Our Craftsmanship</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-brand-gold transition-colors">Journal & Guides</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-brand-gold transition-colors">Contact Support</a></li>
                        <li><a href="#" class="hover:text-brand-gold transition-colors">Shipping & Returns</a></li>
                    </ul>
                </div>

                <!-- Newsletter Form -->
                <div class="space-y-4">
                    <h3 class="text-sm font-semibold tracking-widest uppercase text-brand-gold">Join the Legacy</h3>
                    <p class="text-xs text-brand-cream/60 leading-relaxed font-light">
                        Subscribe for catalog previews, gifting guides, and receive 10% off your first luxury order.
                    </p>
                    <form @submit.prevent="subscribeNewsletter()" class="flex flex-col sm:flex-row gap-2 mt-2">
                        <input type="email" placeholder="Your email address" class="bg-white/10 text-brand-cream text-xs px-4 py-2.5 rounded border border-white/20 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold flex-grow placeholder:text-brand-cream/40" required x-model="newsletterEmail">
                        <button type="submit" class="bg-brand-gold text-brand-maroon text-xs px-4 py-2.5 font-bold uppercase tracking-wider rounded hover:bg-brand-gold-light transition-colors shrink-0">Join</button>
                    </form>
                </div>
            </div>

            <!-- Trust Badges & Payments -->
            <div class="py-8 flex flex-col md:flex-row items-center justify-between gap-6">
                <!-- Trust Badges -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center md:text-left">
                    <div class="flex items-center justify-center md:justify-start space-x-2.5 text-xs text-brand-cream/80">
                        <i data-lucide="shield-check" class="w-5 h-5 text-brand-gold shrink-0"></i>
                        <span>Secure SSL Payment</span>
                    </div>
                    <div class="flex items-center justify-center md:justify-start space-x-2.5 text-xs text-brand-cream/80">
                        <i data-lucide="truck" class="w-5 h-5 text-brand-gold shrink-0"></i>
                        <span>Free Shipping Above ₹1,999</span>
                    </div>
                    <div class="flex items-center justify-center md:justify-start space-x-2.5 text-xs text-brand-cream/80">
                        <i data-lucide="refresh-cw" class="w-5 h-5 text-brand-gold shrink-0"></i>
                        <span>Easy 14-Day Returns</span>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="flex items-center justify-center space-x-4">
                    <span class="text-xs text-brand-cream/60">We Accept:</span>
                    <div class="flex space-x-3 opacity-80">
                        <!-- Custom payment symbols or clean modern text tags -->
                        <span class="text-[10px] uppercase font-bold tracking-widest bg-white/10 px-2 py-1 rounded text-brand-gold border border-white/10">Razorpay</span>
                        <span class="text-[10px] uppercase font-bold tracking-widest bg-white/10 px-2 py-1 rounded text-brand-gold border border-white/10">Stripe</span>
                        <span class="text-[10px] uppercase font-bold tracking-widest bg-white/10 px-2 py-1 rounded text-brand-gold border border-white/10">PayPal</span>
                    </div>
                </div>
            </div>

            <!-- Copyright info -->
            <div class="pt-8 border-t border-brand-cream/5 flex flex-col md:flex-row items-center justify-between text-xs text-brand-cream/40 font-light gap-4">
                <p class="text-center md:text-left">&copy; 2026 BL Jewellery Box & Display Manufacturer. Handcrafted with love. All rights reserved.</p>
                <div class="flex space-x-4">
                    <a href="#" class="hover:text-brand-cream">Privacy Policy</a>
                    <a href="#" class="hover:text-brand-cream">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Discount Modal Popup (First-time buyers) -->
    <div x-show="showPopup" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" x-cloak>
        <div @click.away="showPopup = false" class="bg-brand-cream border border-brand-gold/30 p-8 rounded-lg shadow-2xl max-w-lg w-full relative overflow-hidden transition-all transform duration-300" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
            
            <!-- Elegant Gold Filigree / Accent border inside -->
            <div class="absolute inset-2 border border-brand-gold/20 pointer-events-none"></div>

            <button @click="showPopup = false" class="absolute top-4 right-4 text-brand-charcoal hover:text-brand-maroon z-10">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
            
            <div class="text-center py-4 relative">
                <div class="flex justify-center mb-3">
                    <i data-lucide="gift" class="w-10 h-10 text-brand-maroon"></i>
                </div>
                <h3 class="font-serif text-3xl text-brand-maroon tracking-wide">A Gift for Your Vanity</h3>
                <p class="text-xs text-brand-gold uppercase tracking-[0.25em] font-semibold mt-1">Unlock 10% Off Your First Purchase</p>
                
                <p class="text-sm text-brand-charcoal/80 mt-4 leading-relaxed font-light">
                    Join the Keepsake family today and claim your discount on our collection of handcrafted, personalized jewelry storage solutions.
                </p>

                <form @submit.prevent="submitPopupNewsletter()" class="mt-6 flex flex-col space-y-3">
                    <input type="email" placeholder="Enter your email address" class="w-full bg-white text-brand-charcoal text-sm px-4 py-3 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon text-center focus:ring-1 focus:ring-brand-maroon" required x-model="popupEmail">
                    <button type="submit" class="w-full bg-brand-maroon hover:bg-brand-maroon-light text-brand-cream text-sm font-bold uppercase tracking-wider py-3.5 rounded transition-all duration-200 shadow-md">
                        Reveal Coupon Code
                    </button>
                </form>

                <button @click="showPopup = false" class="text-xs text-brand-charcoal/50 hover:text-brand-maroon underline mt-4 inline-block font-light">
                    No thanks, I will browse first
                </button>
            </div>
        </div>
    </div>

    <!-- Toast Notifications -->
    <div class="fixed bottom-24 left-6 z-50 flex flex-col space-y-3 max-w-sm w-full pointer-events-none">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-transition:enter="transform ease-out duration-300 transition" x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2" x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="max-w-md w-full bg-white border-l-4 border-brand-gold shadow-lg rounded-r-lg pointer-events-auto overflow-hidden flex items-center p-4">
                <div class="flex-shrink-0">
                    <i data-lucide="check-circle" class="w-5 h-5 text-brand-maroon" x-show="toast.type === 'success'"></i>
                    <i data-lucide="heart" class="w-5 h-5 text-brand-gold fill-brand-gold" x-show="toast.type === 'wishlist'"></i>
                </div>
                <div class="ml-3 flex-1">
                    <p class="text-xs font-semibold text-brand-charcoal" x-text="toast.message"></p>
                </div>
                <button @click="removeToast(toast.id)" class="ml-4 flex-shrink-0 text-gray-400 hover:text-gray-600 transition-colors">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        </template>
    </div>

    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize Lucide icons
            if (window.lucide) {
                lucide.createIcons();
            }
        });

        function globalStore() {
            return {
                searchOpen: false,
                mobileMenuOpen: false,
                showPopup: false,
                cartCount: 0,
                wishlistCount: 0,
                popupEmail: '',
                newsletterEmail: '',
                toasts: [],
                
                init() {
                    // Update header counts from localStorage
                    this.updateCounts();

                    // Listen to global events for items being added
                    window.addEventListener('cart-updated', () => this.updateCounts());
                    window.addEventListener('wishlist-updated', () => this.updateCounts());

                    // Display first-time discount popup if they haven't dismissed it
                    const popupDismissed = localStorage.getItem('keepsake_popup_dismissed');
                    if (!popupDismissed) {
                        setTimeout(() => {
                            this.showPopup = true;
                        }, 3000);
                    }
                },

                updateCounts() {
                    const cart = JSON.parse(localStorage.getItem('keepsake_cart')) || [];
                    this.cartCount = cart.reduce((total, item) => total + item.quantity, 0);
                    
                    const wishlist = JSON.parse(localStorage.getItem('keepsake_wishlist')) || [];
                    this.wishlistCount = wishlist.length;
                },

                triggerToast(message, type = 'success') {
                    const id = Date.now();
                    this.toasts.push({ id, message, type });
                    
                    // Auto remove after 3.5s
                    setTimeout(() => {
                        this.removeToast(id);
                    }, 3500);

                    // Re-render icons on new toast
                    setTimeout(() => {
                        if (window.lucide) lucide.createIcons();
                    }, 50);
                },

                removeToast(id) {
                    this.toasts = this.toasts.filter(toast => toast.id !== id);
                },

                subscribeNewsletter() {
                    this.triggerToast('Thank you for subscribing to our newsletter! ✨', 'success');
                    this.newsletterEmail = '';
                },

                submitPopupNewsletter() {
                    localStorage.setItem('keepsake_popup_dismissed', 'true');
                    this.showPopup = false;
                    
                    // Trigger a custom coupon alert modal/toast
                    setTimeout(() => {
                        alert("Welcome to the Keepsake family! Use code 'KEEPSAKE10' at checkout to receive 10% off your purchase.");
                    }, 100);
                    
                    this.triggerToast("Promo code KEEPSAKE10 activated! 🎉", 'success');
                    this.popupEmail = '';
                }
            }
        }

        // Global functions helper for simple onclick integrations
        window.addToCartGlobal = function(productId, productName, price, image, quantity = 1, options = {}) {
            let cart = JSON.parse(localStorage.getItem('keepsake_cart')) || [];
            let itemIndex = cart.findIndex(item => item.id == productId && JSON.stringify(item.options) == JSON.stringify(options));
            
            if (itemIndex > -1) {
                cart[itemIndex].quantity += quantity;
            } else {
                cart.push({ id: productId, name: productName, price, image, quantity, options });
            }
            
            localStorage.setItem('keepsake_cart', JSON.stringify(cart));
            window.dispatchEvent(new Event('cart-updated'));
            
            // Dispatch notification toast
            if (document.body.__x && document.body.__x.$data) {
                document.body.__x.$data.triggerToast(`${productName} added to your cart! 🛍️`, 'success');
            } else {
                // Alpine v3 fallback
                const alpineStore = Alpine.data('globalStore') ? Alpine.store('global') : null;
                const bodyElement = document.querySelector('body');
                if (bodyElement && bodyElement.__x && bodyElement.__x.$data) {
                    bodyElement.__x.$data.triggerToast(`${productName} added to your cart! 🛍️`, 'success');
                } else {
                    alert(`${productName} added to cart!`);
                }
            }
        };

        window.toggleWishlistGlobal = function(productId, productName) {
            let wishlist = JSON.parse(localStorage.getItem('keepsake_wishlist')) || [];
            let index = wishlist.indexOf(productId);
            let added = false;
            
            if (index > -1) {
                wishlist.splice(index, 1);
            } else {
                wishlist.push(productId);
                added = true;
            }
            
            localStorage.setItem('keepsake_wishlist', JSON.stringify(wishlist));
            window.dispatchEvent(new Event('wishlist-updated'));
            
            const msg = added ? `${productName} added to wishlist! 💖` : `${productName} removed from wishlist.`;
            const toastType = added ? 'wishlist' : 'success';
            
            const bodyElement = document.querySelector('body');
            if (bodyElement && bodyElement.__x && bodyElement.__x.$data) {
                bodyElement.__x.$data.triggerToast(msg, toastType);
            } else {
                // Alpine v3 proxy fallback
                try {
                    Alpine.raw(bodyElement.__x.$data).triggerToast(msg, toastType);
                } catch(e) {
                    // console.log(e);
                }
            }
        };
    </script>
</body>
</html>
