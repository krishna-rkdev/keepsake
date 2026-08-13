@extends('layouts.app')

@section('title', 'Shop Jewelry Boxes | Keepsake Co.')

@section('content')
<div class="bg-brand-blush/40 py-10 border-b border-brand-cream-dark/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <h1 class="font-serif text-3xl sm:text-4xl text-brand-maroon">Browse Collection</h1>
        <p class="text-xs sm:text-sm text-brand-charcoal/60 mt-2 font-light">Explore handcrafted organizers, velvet-lined drawers, and custom-engraved keepsake chests.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="{ mobileFiltersOpen: false }">
    <form action="{{ route('shop') }}" method="GET" id="filterForm">
        <!-- Search Query Hold -->
        @if(request('q'))
            <input type="hidden" name="q" value="{{ request('q') }}">
        @endif

        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Sidebar Filters (Desktop) -->
            <aside class="hidden lg:block w-64 shrink-0 space-y-6">
                
                <!-- Active Search indicator -->
                @if(request('q'))
                <div class="bg-brand-maroon/5 border border-brand-maroon/20 p-4 rounded-lg flex items-center justify-between">
                    <div class="text-xs">
                        <span class="text-brand-charcoal/60">Search:</span>
                        <span class="font-bold text-brand-maroon">"{{ request('q') }}"</span>
                    </div>
                    <a href="{{ route('shop', request()->except('q')) }}" class="text-brand-maroon hover:text-brand-gold">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                </div>
                @endif

                <!-- Category Accordion -->
                <div class="border border-brand-cream-dark/50 bg-white rounded-lg p-5 space-y-4">
                    <h3 class="font-serif text-base text-brand-maroon font-bold border-b border-brand-cream-dark/30 pb-2">Category</h3>
                    <div class="space-y-2.5">
                        @foreach($allCategories as $cat)
                        <label class="flex items-center space-x-3 text-sm text-brand-charcoal/80 cursor-pointer">
                            <input type="checkbox" name="category[]" value="{{ $cat }}" 
                                   {{ in_array($cat, (array) request('category')) ? 'checked' : '' }}
                                   class="rounded text-brand-maroon focus:ring-brand-maroon border-gray-300 w-4 h-4"
                                   onchange="document.getElementById('filterForm').submit()">
                            <span>{{ $cat }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Price Filter Accordion -->
                <div class="border border-brand-cream-dark/50 bg-white rounded-lg p-5 space-y-4">
                    <h3 class="font-serif text-base text-brand-maroon font-bold border-b border-brand-cream-dark/30 pb-2">Price Limit</h3>
                    <div class="space-y-4" x-data="{ price: {{ request('price_max', 5000) }} }">
                        <div class="flex justify-between text-xs font-semibold text-brand-charcoal/70">
                            <span>₹300</span>
                            <span class="text-brand-maroon font-bold" x-text="'₹' + Number(price).toLocaleString()"></span>
                        </div>
                        <input type="range" name="price_max" min="300" max="5000" step="100" 
                               x-model="price" 
                               onchange="document.getElementById('filterForm').submit()"
                               class="w-full h-1.5 bg-brand-cream-dark rounded-lg appearance-none cursor-pointer accent-brand-maroon">
                    </div>
                </div>

                <!-- Material Accordion -->
                <div class="border border-brand-cream-dark/50 bg-white rounded-lg p-5 space-y-4">
                    <h3 class="font-serif text-base text-brand-maroon font-bold border-b border-brand-cream-dark/30 pb-2">Material</h3>
                    <div class="space-y-2.5">
                        @foreach($allMaterials as $mat)
                        <label class="flex items-center space-x-3 text-sm text-brand-charcoal/80 cursor-pointer">
                            <input type="checkbox" name="material[]" value="{{ $mat }}"
                                   {{ in_array($mat, (array) request('material')) ? 'checked' : '' }}
                                   class="rounded text-brand-maroon focus:ring-brand-maroon border-gray-300 w-4 h-4"
                                   onchange="document.getElementById('filterForm').submit()">
                            <span>{{ $mat }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Size Accordion -->
                <div class="border border-brand-cream-dark/50 bg-white rounded-lg p-5 space-y-4">
                    <h3 class="font-serif text-base text-brand-maroon font-bold border-b border-brand-cream-dark/30 pb-2">Size</h3>
                    <div class="space-y-2.5">
                        @foreach($allSizes as $sz)
                        <label class="flex items-center space-x-3 text-sm text-brand-charcoal/80 cursor-pointer">
                            <input type="checkbox" name="size[]" value="{{ $sz }}"
                                   {{ in_array($sz, (array) request('size')) ? 'checked' : '' }}
                                   class="rounded text-brand-maroon focus:ring-brand-maroon border-gray-300 w-4 h-4"
                                   onchange="document.getElementById('filterForm').submit()">
                            <span>{{ $sz }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Occasion Accordion -->
                <div class="border border-brand-cream-dark/50 bg-white rounded-lg p-5 space-y-4">
                    <h3 class="font-serif text-base text-brand-maroon font-bold border-b border-brand-cream-dark/30 pb-2">Occasion</h3>
                    <div class="space-y-2.5">
                        @foreach($allOccasions as $occ)
                        <label class="flex items-center space-x-3 text-sm text-brand-charcoal/80 cursor-pointer">
                            <input type="checkbox" name="occasion[]" value="{{ $occ }}"
                                   {{ in_array($occ, (array) request('occasion')) ? 'checked' : '' }}
                                   class="rounded text-brand-maroon focus:ring-brand-maroon border-gray-300 w-4 h-4"
                                   onchange="document.getElementById('filterForm').submit()">
                            <span>{{ $occ }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('shop') }}" class="block text-center text-xs font-bold uppercase tracking-wider text-brand-maroon hover:text-brand-gold py-3 bg-brand-blush border border-brand-maroon/20 rounded-md transition-colors">
                    Reset All Filters
                </a>
            </aside>

            <!-- Main Shop Content -->
            <div class="flex-grow space-y-6">
                <!-- Controls bar (Grid vs list, Sorting, Filter toggler on mobile) -->
                <div class="flex items-center justify-between border border-brand-cream-dark/50 bg-white rounded-lg px-5 py-4">
                    <div class="text-xs text-brand-charcoal/70">
                        Showing <span class="font-bold text-brand-maroon">{{ $products->count() }}</span> products
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Mobile Filter Toggle -->
                        <button type="button" @click="mobileFiltersOpen = true" class="lg:hidden flex items-center space-x-1.5 text-sm text-brand-charcoal hover:text-brand-maroon font-semibold">
                            <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
                            <span>Filters</span>
                        </button>

                        <!-- Sorting Dropdown -->
                        <div class="flex items-center space-x-2">
                            <label for="sort" class="text-xs text-brand-charcoal/60 hidden sm:inline">Sort By:</label>
                            <select name="sort" id="sort" class="text-xs border-brand-cream-dark/50 rounded bg-white py-1.5 pl-3.5 pr-8 focus:outline-none focus:border-brand-maroon focus:ring-0 text-brand-charcoal font-semibold cursor-pointer" onchange="document.getElementById('filterForm').submit()">
                                <option value="default" {{ request('sort') == 'default' ? 'selected' : '' }}>Featured</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Customer Rating</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                @if($products->isEmpty())
                <div class="text-center py-20 bg-white rounded-lg border border-brand-cream-dark/50 space-y-4">
                    <i data-lucide="inbox" class="w-16 h-16 text-brand-gold/40 mx-auto"></i>
                    <h3 class="font-serif text-2xl text-brand-maroon">No Jewelry Boxes Match</h3>
                    <p class="text-sm text-brand-charcoal/60 max-w-sm mx-auto font-light">Try loosening your filters or resetting them to discover other elegant organizers.</p>
                    <a href="{{ route('shop') }}" class="inline-block bg-brand-maroon text-brand-cream px-6 py-2.5 text-xs font-bold uppercase tracking-wider rounded mt-2 hover:bg-brand-maroon-light">
                        Clear All Filters
                    </a>
                </div>
                @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                    <div class="bg-white rounded-lg overflow-hidden border border-brand-cream-dark/20 shadow-sm hover:shadow-md transition-all duration-300 group flex flex-col justify-between">
                        <div class="relative overflow-hidden bg-brand-cream h-64">
                            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            
                            @if(isset($product['best_seller']) && $product['best_seller'])
                            <div class="absolute top-3 left-3">
                                <span class="bg-brand-maroon text-brand-cream text-[9px] uppercase font-bold tracking-widest px-2.5 py-0.5 rounded shadow-sm">Best Seller</span>
                            </div>
                            @endif

                            <div class="absolute top-3 right-3">
                                <button type="button" onclick="toggleWishlistGlobal({{ $product['id'] }}, '{{ $product['name'] }}')" class="w-8 h-8 rounded-full bg-white text-brand-charcoal hover:text-brand-maroon hover:scale-105 transition-all flex items-center justify-center shadow">
                                    <i data-lucide="heart" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>

                        <div class="p-5 flex-grow flex flex-col justify-between space-y-3">
                            <div class="space-y-1">
                                <span class="text-[9px] tracking-widest uppercase text-brand-charcoal/50 font-bold">{{ $product['category'] }}</span>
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
                                <p class="text-xs text-brand-charcoal/70 line-clamp-2 font-light">{{ $product['description'] }}</p>
                            </div>

                            <div class="pt-3 border-t border-brand-cream-dark/20 flex items-center justify-between">
                                <span class="text-sm font-bold text-brand-maroon">₹{{ number_format($product['price']) }}</span>
                                <button type="button" onclick="addToCartGlobal({{ $product['id'] }}, '{{ $product['name'] }}', {{ $product['price'] }}, '{{ $product['image'] }}', 1)" class="text-brand-maroon hover:text-brand-gold text-xs uppercase tracking-wider font-bold transition-colors">
                                    + Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

        </div>

        <!-- Mobile Filters Modal Drawer -->
        <div x-show="mobileFiltersOpen" class="fixed inset-0 z-50 overflow-hidden lg:hidden" x-cloak>
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="mobileFiltersOpen = false"></div>
            <div class="absolute inset-y-0 right-0 max-w-xs w-full bg-brand-cream shadow-xl flex flex-col justify-between py-6 px-6 border-l border-brand-cream-dark overflow-y-auto">
                <div class="space-y-6">
                    <div class="flex items-center justify-between pb-4 border-b border-brand-cream-dark">
                        <h2 class="font-serif text-lg text-brand-maroon font-bold">Filters</h2>
                        <button type="button" @click="mobileFiltersOpen = false" class="text-brand-charcoal hover:text-brand-maroon">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <!-- Category -->
                    <div class="space-y-3">
                        <h3 class="font-serif text-sm font-bold text-brand-maroon">Category</h3>
                        <div class="space-y-2">
                            @foreach($allCategories as $cat)
                            <label class="flex items-center space-x-3 text-xs text-brand-charcoal cursor-pointer">
                                <input type="checkbox" name="category[]" value="{{ $cat }}" 
                                       {{ in_array($cat, (array) request('category')) ? 'checked' : '' }}
                                       class="rounded text-brand-maroon focus:ring-brand-maroon border-gray-300 w-3.5 h-3.5"
                                       onchange="document.getElementById('filterForm').submit()">
                                <span>{{ $cat }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Limit -->
                    <div class="space-y-3">
                        <h3 class="font-serif text-sm font-bold text-brand-maroon">Price Limit</h3>
                        <div class="space-y-2" x-data="{ priceMobile: {{ request('price_max', 5000) }} }">
                            <div class="flex justify-between text-[10px] font-semibold text-brand-charcoal/70">
                                <span>₹300</span>
                                <span class="text-brand-maroon font-bold" x-text="'₹' + Number(priceMobile).toLocaleString()"></span>
                            </div>
                            <input type="range" name="price_max" min="300" max="5000" step="100" 
                                   x-model="priceMobile" 
                                   onchange="document.getElementById('filterForm').submit()"
                                   class="w-full h-1.5 bg-brand-cream-dark rounded-lg appearance-none cursor-pointer accent-brand-maroon">
                        </div>
                    </div>

                    <!-- Material -->
                    <div class="space-y-3">
                        <h3 class="font-serif text-sm font-bold text-brand-maroon">Material</h3>
                        <div class="space-y-2">
                            @foreach($allMaterials as $mat)
                            <label class="flex items-center space-x-3 text-xs text-brand-charcoal cursor-pointer">
                                <input type="checkbox" name="material[]" value="{{ $mat }}"
                                       {{ in_array($mat, (array) request('material')) ? 'checked' : '' }}
                                       class="rounded text-brand-maroon focus:ring-brand-maroon border-gray-300 w-3.5 h-3.5"
                                       onchange="document.getElementById('filterForm').submit()">
                                <span>{{ $mat }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Size -->
                    <div class="space-y-3">
                        <h3 class="font-serif text-sm font-bold text-brand-maroon">Size</h3>
                        <div class="space-y-2">
                            @foreach($allSizes as $sz)
                            <label class="flex items-center space-x-3 text-xs text-brand-charcoal cursor-pointer">
                                <input type="checkbox" name="size[]" value="{{ $sz }}"
                                       {{ in_array($sz, (array) request('size')) ? 'checked' : '' }}
                                       class="rounded text-brand-maroon focus:ring-brand-maroon border-gray-300 w-3.5 h-3.5"
                                       onchange="document.getElementById('filterForm').submit()">
                                <span>{{ $sz }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Occasion -->
                    <div class="space-y-3">
                        <h3 class="font-serif text-sm font-bold text-brand-maroon">Occasion</h3>
                        <div class="space-y-2">
                            @foreach($allOccasions as $occ)
                            <label class="flex items-center space-x-3 text-xs text-brand-charcoal cursor-pointer">
                                <input type="checkbox" name="occasion[]" value="{{ $occ }}"
                                       {{ in_array($occ, (array) request('occasion')) ? 'checked' : '' }}
                                       class="rounded text-brand-maroon focus:ring-brand-maroon border-gray-300 w-3.5 h-3.5"
                                       onchange="document.getElementById('filterForm').submit()">
                                <span>{{ $occ }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-brand-cream-dark mt-6 space-y-3">
                    <a href="{{ route('shop') }}" class="block text-center text-xs font-bold uppercase tracking-wider text-brand-maroon hover:text-brand-gold py-3 bg-brand-blush border border-brand-maroon/20 rounded-md">
                        Reset All Filters
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
