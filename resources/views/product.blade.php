@extends('layouts.app')

@section('title', $product['name'] . ' | Keepsake Co.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="productPage({{ json_encode($product) }})">
    
    <!-- Breadcrumbs -->
    <nav class="flex text-xs tracking-wider uppercase text-brand-charcoal/50 mb-8 space-x-2">
        <a href="{{ route('home') }}" class="hover:text-brand-maroon transition-colors">Home</a>
        <span>/</span>
        <a href="{{ route('shop') }}" class="hover:text-brand-maroon transition-colors">Shop</a>
        <span>/</span>
        <a href="{{ route('shop') }}?category={{ urlencode($product['category']) }}" class="hover:text-brand-maroon transition-colors">{{ $product['category'] }}</a>
        <span>/</span>
        <span class="text-brand-charcoal/80 font-semibold">{{ $product['name'] }}</span>
    </nav>

    <!-- Product Layout Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
        
        <!-- Left: Image Gallery -->
        <div class="space-y-4">
            <div class="relative bg-white rounded-lg overflow-hidden border border-brand-cream-dark/50 shadow-sm aspect-square select-none group">
                <img :src="activeImage" alt="{{ $product['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute top-4 right-4">
                    <button type="button" @click="toggleWishlist()" class="w-10 h-10 rounded-full bg-white text-brand-charcoal hover:text-brand-maroon flex items-center justify-center shadow-md transition-transform hover:scale-105">
                        <i data-lucide="heart" class="w-5 h-5" :class="isWishlisted ? 'fill-brand-gold text-brand-gold' : ''"></i>
                    </button>
                </div>
            </div>

            <!-- Thumbnails -->
            <div class="grid grid-cols-4 gap-4">
                @foreach($product['images'] as $img)
                <button type="button" @click="activeImage = '{{ $img }}'" class="aspect-square rounded border overflow-hidden hover:border-brand-maroon transition-all focus:outline-none" :class="activeImage === '{{ $img }}' ? 'border-brand-maroon ring-1 ring-brand-maroon' : 'border-brand-cream-dark/50'">
                    <img src="{{ $img }}" alt="Thumbnail" class="w-full h-full object-cover">
                </button>
                @endforeach
            </div>
        </div>

        <!-- Right: Product Information & Customization -->
        <div class="space-y-6">
            
            <!-- Headline -->
            <div class="space-y-2">
                <span class="text-xs tracking-widest uppercase text-brand-gold font-bold">{{ $product['category'] }}</span>
                <h1 class="font-serif text-3xl sm:text-4xl text-brand-maroon font-bold leading-tight">{{ $product['name'] }}</h1>
                
                <!-- Ratings Summary -->
                <div class="flex items-center space-x-2 text-xs text-yellow-500 pt-1">
                    <div class="flex">
                        @for($i = 1; $i <= 5; $i++)
                            <i data-lucide="star" class="w-4 h-4 fill-current text-brand-gold"></i>
                        @endfor
                    </div>
                    <span class="text-brand-charcoal/70">({{ $product['reviews_count'] }} verified customer reviews)</span>
                </div>
            </div>

            <!-- Price -->
            <div class="flex items-baseline space-x-3 border-y border-brand-cream-dark/30 py-4">
                <span class="text-2xl sm:text-3xl font-bold text-brand-maroon" x-text="'₹' + Number(totalPrice).toLocaleString()"></span>
                <span class="text-xs text-brand-charcoal/50 leading-none">Includes GST</span>
            </div>

            <!-- Short Description -->
            <p class="text-sm text-brand-charcoal/70 leading-relaxed font-light">
                {{ $product['description'] }}
            </p>

            <!-- Customizations -->
            <div class="space-y-5 pt-2">
                
                <!-- Size Selector -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-xs">
                        <span class="font-bold text-brand-charcoal">Size: <span class="text-brand-charcoal/60 uppercase font-semibold" x-text="selectedSize"></span></span>
                        <button type="button" @click="showSizeChart = true" class="text-brand-maroon hover:text-brand-gold font-semibold underline">Size Chart & Details</button>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <template x-for="sz in ['Small', 'Medium', 'Large', 'Custom']" :key="sz">
                            <button type="button" @click="selectedSize = sz" class="border py-2.5 px-6 rounded text-xs uppercase tracking-wider font-semibold transition-all focus:outline-none" :class="selectedSize === sz ? 'bg-brand-maroon text-brand-cream border-brand-maroon shadow-sm' : 'bg-white text-brand-charcoal/70 border-brand-cream-dark hover:border-brand-charcoal' " x-text="sz"></button>
                        </template>
                    </div>

                    <!-- Custom Dimensions Input Drawer -->
                    <div x-show="selectedSize === 'Custom'" x-collapse class="border border-brand-gold/30 bg-brand-blush/60 p-5 rounded-lg space-y-4 relative mt-3" x-cloak>
                        <div class="absolute inset-1 border border-brand-gold/15 pointer-events-none rounded"></div>
                        <h4 class="text-xs font-bold text-brand-maroon uppercase tracking-wider">Specify Custom Dimensions</h4>
                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold text-brand-charcoal mb-1">Width (cm)</label>
                                <input type="number" x-model="customWidth" min="5" max="100" placeholder="Width" class="w-full bg-white text-brand-charcoal text-xs px-2.5 py-2 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-brand-charcoal mb-1">Length (cm)</label>
                                <input type="number" x-model="customLength" min="5" max="100" placeholder="Length" class="w-full bg-white text-brand-charcoal text-xs px-2.5 py-2 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-brand-charcoal mb-1">Height (cm)</label>
                                <input type="number" x-model="customHeight" min="5" max="100" placeholder="Height" class="w-full bg-white text-brand-charcoal text-xs px-2.5 py-2 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon">
                            </div>
                        </div>
                        <p class="text-[10px] text-brand-charcoal/60 leading-relaxed font-light">
                            * Custom dimensions might affect final crafting price and timing depending on material requirements.
                        </p>
                    </div>
                </div>

                <!-- Personalization (Emotional & Marketing Value) -->
                <div class="border border-brand-gold/30 bg-brand-blush/60 p-5 rounded-lg space-y-4 relative">
                    <div class="absolute inset-1 border border-brand-gold/15 pointer-events-none rounded"></div>
                    
                    <div class="flex items-start space-x-3">
                        <input type="checkbox" id="personalize_check" x-model="personalized" class="rounded text-brand-maroon focus:ring-brand-maroon border-brand-gold/40 mt-1 cursor-pointer w-4 h-4">
                        <label for="personalize_check" class="text-xs sm:text-sm font-semibold text-brand-maroon cursor-pointer">
                            Add Laser-Engraved Personalization (+₹300)
                            <span class="block text-[10px] text-brand-charcoal/60 font-light mt-0.5">Perfect for names, custom monograms, or wedding milestone dates.</span>
                        </label>
                    </div>

                    <!-- Personalized Form Input Drawer -->
                    <div x-show="personalized" x-collapse class="space-y-3.5 pt-2" x-cloak>
                        <div>
                            <label class="block text-xs font-bold text-brand-charcoal mb-1.5">Engraving Text (Max 25 Characters)</label>
                            <input type="text" x-model="personalizationText" maxlength="25" placeholder="e.g. Pri & Amit 2026 / Meera" class="w-full bg-white text-brand-charcoal text-xs px-3.5 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon placeholder:text-gray-400">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-brand-charcoal mb-1.5">Font Style</label>
                            <select x-model="personalizationFont" class="w-full bg-white text-xs px-3 py-2 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon text-brand-charcoal">
                                <option value="Elegant Script">Elegant Script (Romantic / Weddings)</option>
                                <option value="Classic Serif">Classic Serif (Traditions / Heirlooms)</option>
                                <option value="Modern Sans">Modern Sans (Sleek / Travelers)</option>
                            </select>
                        </div>
                        <div class="text-[10px] text-brand-gold-dark font-semibold italic">
                            * Custom orders are handcrafted and require an additional 2 days to prepare.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quantity & CTA Actions -->
            <div class="flex flex-col sm:flex-row gap-4 pt-4 border-t border-brand-cream-dark/30">
                <!-- Quantity Adjuster -->
                <div class="flex items-center justify-between border border-brand-cream-dark rounded bg-white w-full sm:w-32 py-2 px-3">
                    <button type="button" @click="quantity > 1 ? quantity-- : null" class="text-brand-charcoal/60 hover:text-brand-maroon p-1 font-semibold">&minus;</button>
                    <span class="text-sm font-semibold text-brand-charcoal" x-text="quantity"></span>
                    <button type="button" @click="quantity++" class="text-brand-charcoal/60 hover:text-brand-maroon p-1 font-semibold">&plus;</button>
                </div>

                <!-- Add to Cart Button -->
                <button type="button" @click="addToCart()" class="flex-grow bg-brand-maroon text-brand-cream hover:bg-brand-maroon-light py-3 px-8 text-sm font-bold uppercase tracking-wider rounded transition-all duration-200 shadow-md hover:scale-[1.01] text-center">
                    Add to Cart
                </button>
            </div>

            <!-- Key Trust Bullets -->
            <div class="grid grid-cols-2 gap-4 text-xs text-brand-charcoal/70 pt-4">
                <div class="flex items-center space-x-2">
                    <i data-lucide="shield-check" class="w-4 h-4 text-brand-gold shrink-0"></i>
                    <span>Anti-Tarnish Treated</span>
                </div>
                <div class="flex items-center space-x-2">
                    <i data-lucide="package" class="w-4 h-4 text-brand-gold shrink-0"></i>
                    <span>Ready for Gift Wrapping</span>
                </div>
                <div class="flex items-center space-x-2">
                    <i data-lucide="truck" class="w-4 h-4 text-brand-gold shrink-0"></i>
                    <span>Dispatched in 48 Hours</span>
                </div>
                <div class="flex items-center space-x-2">
                    <i data-lucide="award" class="w-4 h-4 text-brand-gold shrink-0"></i>
                    <span>Handcrafted Guarantee</span>
                </div>
            </div>

        </div>

    </div>

    <!-- Product Description Tabs -->
    <div class="mt-20 border border-brand-cream-dark/50 bg-white rounded-lg overflow-hidden shadow-sm" x-data="{ activeTab: 'description' }">
        <nav class="flex border-b border-brand-cream-dark/40 bg-brand-blush/40 overflow-x-auto">
            <button @click="activeTab = 'description'" class="px-6 py-4 text-xs sm:text-sm font-bold uppercase tracking-widest border-r border-brand-cream-dark/40 transition-colors focus:outline-none" :class="activeTab === 'description' ? 'bg-white text-brand-maroon border-b-2 border-b-brand-maroon' : 'text-brand-charcoal/60 hover:bg-white/50'">
                Description
            </button>
            <button @click="activeTab = 'specs'" class="px-6 py-4 text-xs sm:text-sm font-bold uppercase tracking-widest border-r border-brand-cream-dark/40 transition-colors focus:outline-none" :class="activeTab === 'specs' ? 'bg-white text-brand-maroon border-b-2 border-b-brand-maroon' : 'text-brand-charcoal/60 hover:bg-white/50'">
                Specifications
            </button>
            <button @click="activeTab = 'care'" class="px-6 py-4 text-xs sm:text-sm font-bold uppercase tracking-widest transition-colors focus:outline-none" :class="activeTab === 'care' ? 'bg-white text-brand-maroon border-b-2 border-b-brand-maroon' : 'text-brand-charcoal/60 hover:bg-white/50'">
                Materials & Care
            </button>
        </nav>

        <div class="p-6 sm:p-8">
            <!-- Description Tab -->
            <div x-show="activeTab === 'description'" class="space-y-4" x-transition>
                <h3 class="font-serif text-xl text-brand-maroon font-bold">Timeless Storage Solution</h3>
                <p class="text-sm text-brand-charcoal/70 leading-relaxed font-light">
                    {{ $product['description'] }}
                </p>
                <p class="text-sm text-brand-charcoal/70 leading-relaxed font-light">
                    Our master artisans select only prime quality grain woods to minimize warping. The velvet padding is lined meticulously by hand, ensuring that jewelry is nested gently. The metal hooks and key mechanisms are made of solid brass with an antique finish to round up the luxury vanity appearance.
                </p>
            </div>

            <!-- Specs Tab -->
            <div x-show="activeTab === 'specs'" class="space-y-4" x-transition x-cloak>
                <h3 class="font-serif text-xl text-brand-maroon font-bold">Technical Specifications</h3>
                <table class="min-w-full divide-y divide-brand-cream-dark/40 text-sm">
                    <tbody class="divide-y divide-brand-cream-dark/30 text-brand-charcoal/80">
                        <tr>
                            <td class="py-3 font-semibold w-1/3">Dimensions</td>
                            <td class="py-3 font-light">{{ $product['dimensions'] }}</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-semibold">Compartment Layout</td>
                            <td class="py-3 font-light">{{ $product['compartments'] }}</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-semibold">Base Wood Material</td>
                            <td class="py-3 font-light">{{ $product['material'] }}</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-semibold">Interior Lining</td>
                            <td class="py-3 font-light">Specialized Tarnish-Resistant Velvet Suede</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-semibold">Hardware</td>
                            <td class="py-3 font-light">Solid Brass Hinge & Key Lock System</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Care Tab -->
            <div x-show="activeTab === 'care'" class="space-y-4" x-transition x-cloak>
                <h3 class="font-serif text-xl text-brand-maroon font-bold">Preserving Your Keepsake</h3>
                <ul class="list-disc pl-5 text-sm text-brand-charcoal/70 space-y-2 font-light">
                    <li>Keep the jewelry box away from direct damp areas or proximity to vapor sources like washroom entrances.</li>
                    <li>Clean the exterior wood surface with a soft, slightly damp cotton cloth. Never use harsh chemical varnishes or alcohol.</li>
                    <li>Use a mini lint roller or clean dry soft bristle makeup brush to clear particles from velvet grids.</li>
                    <li>Avoid dropping the box or applying heavy load on the lid to protect alignment of the brass joints.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <div class="mt-20 space-y-8">
        <h2 class="font-serif text-2xl text-brand-maroon text-center sm:text-left">You May Also Cherish</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($related as $p)
            <div class="bg-white rounded-lg overflow-hidden border border-brand-cream-dark/20 shadow-sm hover:shadow-md transition-all duration-300 group flex flex-col justify-between">
                <div class="relative overflow-hidden bg-brand-cream h-56">
                    <img src="{{ $p['image'] }}" alt="{{ $p['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-3 right-3">
                        <button type="button" onclick="toggleWishlistGlobal({{ $p['id'] }}, '{{ $p['name'] }}')" class="w-8 h-8 rounded-full bg-white text-brand-charcoal hover:text-brand-maroon flex items-center justify-center shadow">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="p-5 flex-grow flex flex-col justify-between space-y-3">
                    <div class="space-y-1">
                        <span class="text-[9px] tracking-widest uppercase text-brand-charcoal/50 font-bold">{{ $p['category'] }}</span>
                        <h3 class="font-serif text-base text-brand-maroon group-hover:text-brand-gold transition-colors truncate">
                            <a href="{{ route('product.show', $p['id']) }}">{{ $p['name'] }}</a>
                        </h3>
                        <span class="text-xs text-brand-charcoal/70">₹{{ number_format($p['price']) }}</span>
                    </div>

                    <div class="pt-3 border-t border-brand-cream-dark/20 flex items-center justify-between">
                        <a href="{{ route('product.show', $p['id']) }}" class="text-brand-maroon hover:text-brand-gold text-xs uppercase tracking-wider font-bold transition-colors">
                            View Details
                        </a>
                        <button type="button" onclick="addToCartGlobal({{ $p['id'] }}, '{{ $p['name'] }}', {{ $p['price'] }}, '{{ $p['image'] }}', 1)" class="text-brand-maroon hover:text-brand-gold text-xs uppercase tracking-wider font-bold">
                            + Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Customer Reviews -->
    <div class="mt-20 border border-brand-cream-dark/50 bg-white rounded-lg p-6 sm:p-8 space-y-8 shadow-sm">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 pb-6 border-b border-brand-cream-dark/30">
            <div>
                <h2 class="font-serif text-2xl text-brand-maroon">Customer Reviews</h2>
                <div class="flex items-center space-x-2 text-sm text-yellow-500 pt-1">
                    <div class="flex">
                        @for($i = 1; $i <= 5; $i++)
                            <i data-lucide="star" class="w-4 h-4 fill-current text-brand-gold"></i>
                        @endfor
                    </div>
                    <span class="text-brand-charcoal font-bold">{{ $product['rating'] }} out of 5</span>
                    <span class="text-brand-charcoal/50 text-xs">based on {{ $product['reviews_count'] }} ratings</span>
                </div>
            </div>
            <button type="button" class="bg-brand-maroon text-brand-cream hover:bg-brand-maroon-light px-6 py-3 text-xs uppercase tracking-wider font-bold rounded transition-colors" onclick="alert('Thank you for choosing Keepsake Co.! Reviews are only open for verified owners. Please log in to write your review.')">
                Write a Review
            </button>
        </div>

        <!-- Sample Reviews list -->
        <div class="space-y-6">
            @foreach($reviews as $rev)
            <div class="space-y-2 pb-6 border-b border-brand-cream-dark/20 last:border-b-0 last:pb-0">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <span class="text-sm font-bold text-brand-charcoal">{{ $rev['author'] }}</span>
                        @if($rev['verified'])
                        <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[9px] uppercase font-bold tracking-widest px-1.5 py-0.5 rounded">Verified Owner</span>
                        @endif
                    </div>
                    <span class="text-xs text-brand-charcoal/40 font-light">{{ $rev['date'] }}</span>
                </div>
                <div class="flex text-yellow-500">
                    @for($i = 1; $i <= 5; $i++)
                        <i data-lucide="star" class="w-3.5 h-3.5 {{ $i <= $rev['rating'] ? 'fill-current text-brand-gold' : 'text-gray-300' }}"></i>
                    @endfor
                </div>
                <h4 class="text-sm font-bold text-brand-maroon">{{ $rev['title'] }}</h4>
                <p class="text-sm text-brand-charcoal/70 leading-relaxed font-light">{{ $rev['comment'] }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Size Chart Drawer Modal -->
    <div x-show="showSizeChart" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" x-cloak>
        <div @click.away="showSizeChart = false" class="bg-brand-cream p-8 rounded-lg shadow-2xl max-w-xl w-full relative overflow-hidden transition-all transform duration-300">
            <div class="absolute inset-2 border border-brand-gold/20 pointer-events-none rounded"></div>
            <button @click="showSizeChart = false" class="absolute top-4 right-4 text-brand-charcoal hover:text-brand-maroon">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>

            <div class="space-y-4 py-2">
                <h3 class="font-serif text-2xl text-brand-maroon text-center">Keepsake Box Size Guide</h3>
                <p class="text-xs text-brand-charcoal/60 leading-relaxed text-center font-light">Compare layout capacities and pick the companion that best nests your vanity collection.</p>
                
                <table class="min-w-full divide-y divide-brand-cream-dark/50 text-xs text-left mt-4 border border-brand-cream-dark/40 bg-white">
                    <thead class="bg-brand-blush/60 text-brand-maroon font-bold">
                        <tr>
                            <th class="py-2.5 px-4">Size</th>
                            <th class="py-2.5 px-4">Dimensions</th>
                            <th class="py-2.5 px-4">Capacity details</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-cream-dark/30 text-brand-charcoal/80 font-light">
                        <tr>
                            <td class="py-2.5 px-4 font-bold">Small</td>
                            <td class="py-2.5 px-4">15cm x 12cm x 9cm</td>
                            <td class="py-2.5 px-4">6 ring slots, 2 mini decks. Good for travels & daily wear.</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 px-4 font-bold">Medium</td>
                            <td class="py-2.5 px-4">24cm x 16cm x 11cm</td>
                            <td class="py-2.5 px-4">10 ring rolls, 4 grid spots, lid mirror. Best for statement earrings.</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 px-4 font-bold">Large</td>
                            <td class="py-2.5 px-4">30cm x 24cm x 15cm</td>
                            <td class="py-2.5 px-4">Double decker, 6 lower drawers, ring grids. Fits heavy wedding jewelry.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
    function productPage(product) {
        return {
            product: product,
            activeImage: product.image,
            selectedSize: 'Medium',
            customWidth: '',
            customLength: '',
            customHeight: '',
            personalized: false,
            personalizationText: '',
            personalizationFont: 'Elegant Script',
            quantity: 1,
            isWishlisted: false,
            showSizeChart: false,

            init() {
                // Check if current item is wishlisted
                const wishlist = JSON.parse(localStorage.getItem('keepsake_wishlist')) || [];
                this.isWishlisted = wishlist.includes(this.product.id);
            },

            get totalPrice() {
                let price = this.product.price;
                if (this.personalized) {
                    price += 300;
                }
                return price * this.quantity;
            },

            addToCart() {
                let sizeVal = this.selectedSize;
                if (this.selectedSize === 'Custom') {
                    if (!this.customWidth || !this.customLength || !this.customHeight) {
                        alert('Please fill in all custom dimensions (Width, Length, Height).');
                        return;
                    }
                    sizeVal = `Custom (${this.customWidth}x${this.customLength}x${this.customHeight} cm)`;
                }

                const options = {
                    size: sizeVal,
                };
                if (this.personalized && this.personalizationText) {
                    options.personalization = {
                        text: this.personalizationText,
                        font: this.personalizationFont
                    }
                }

                let unitPrice = this.product.price;
                if (this.personalized) {
                    unitPrice += 300;
                }

                window.addToCartGlobal(
                    this.product.id,
                    this.product.name,
                    unitPrice,
                    this.product.image,
                    this.quantity,
                    options
                );
            },

            toggleWishlist() {
                window.toggleWishlistGlobal(this.product.id, this.product.name);
                this.isWishlisted = !this.isWishlisted;
            }
        }
    }
</script>
@endsection
