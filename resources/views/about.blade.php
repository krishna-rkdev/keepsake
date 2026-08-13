@extends('layouts.app')

@section('title', 'Our Craft & Story | Keepsake Co.')

@section('content')
<!-- Header Banner -->
<div class="bg-brand-maroon text-brand-cream py-20 text-center relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&q=80&w=1600')] bg-cover bg-center opacity-15"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-4">
        <span class="text-brand-gold uppercase tracking-[0.25em] text-xs font-bold">The Heritage Journey</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-white">Carving Stories Into Hardwood</h1>
        <p class="text-sm text-brand-cream/80 max-w-xl mx-auto font-light leading-relaxed">Discover how a simple vision to protect precious heirlooms blossomed into an artisanal legacy of jewelry storage design.</p>
    </div>
</div>

<!-- Section: Brand Story -->
<section class="py-20 bg-brand-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="space-y-6">
                <span class="text-brand-maroon uppercase tracking-widest text-xs font-bold">How It Began</span>
                <h2 class="font-serif text-3xl sm:text-4xl text-brand-maroon leading-tight">Preserving Legacy, One Corner Box at a Time</h2>
                <div class="w-16 h-0.5 bg-brand-gold"></div>
                
                <p class="text-sm text-brand-charcoal/80 leading-relaxed font-light">
                    Keepsake Co. was founded under a simple premise: a jewelry box is never just a storage container. It represents milestone memories. It holds the wedding ring passed down by a grandmother, the birthday earrings gifted by a father, or the delicate gold bracelet a woman buys herself to mark a promotion.
                </p>
                <p class="text-sm text-brand-charcoal/80 leading-relaxed font-light">
                    Our founder, Meera Roy, noticed that modern boxes were mass-produced using cheap cardboard and toxic synthetic glues that tarnished silver and discolored gemstones. Inspired by the antique teak wedding chest she inherited from her mother, she set out to revive the traditional art of slow, solid woodworking.
                </p>
                <p class="text-sm text-brand-charcoal/80 leading-relaxed font-light">
                    Today, Keepsake Co. unites master woodcarvers and velvet lining designers under a single banner, creating functional dressing table art pieces that protect what you cherish most.
                </p>
            </div>
            
            <div class="relative">
                <div class="rounded-lg overflow-hidden border border-brand-gold/30 shadow-xl relative z-10">
                    <img src="https://images.unsplash.com/photo-1590548784585-645d8b7f487e?auto=format&fit=crop&q=80&w=800" alt="Master carver detailing box" class="w-full h-[400px] object-cover">
                </div>
                <!-- Accent background borders -->
                <div class="absolute -top-6 -right-6 w-48 h-48 border-2 border-brand-gold rounded-lg -z-0"></div>
                <div class="absolute -bottom-6 -left-6 w-48 h-48 border-2 border-brand-maroon/20 rounded-lg -z-0"></div>
            </div>
        </div>
    </div>
</section>

<!-- Section: The Craftsmanship Steps -->
<section class="py-20 bg-brand-blush/60 border-y border-brand-cream-dark/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto space-y-2 mb-16">
            <span class="text-brand-maroon uppercase tracking-widest text-xs font-bold">Step-by-Step Craft</span>
            <h2 class="font-serif text-3xl text-brand-maroon">The Making of a Keepsake</h2>
            <p class="text-sm text-brand-charcoal/60 font-light mt-2">Every box goes through weeks of patient seasoning, carving, and careful lining.</p>
            <div class="w-12 h-0.5 bg-brand-gold mx-auto mt-4"></div>
        </div>

        <!-- Vertical Timeline/Steps -->
        <div class="space-y-12 max-w-4xl mx-auto">
            <!-- Step 1 -->
            <div class="flex flex-col md:flex-row gap-8 items-start relative">
                <div class="flex-shrink-0 w-12 h-12 bg-brand-maroon text-brand-cream rounded-full flex items-center justify-center font-serif text-lg font-bold shadow-md z-10">01</div>
                <div class="bg-white p-6 rounded-lg border border-brand-cream-dark/40 shadow-sm flex-grow space-y-2">
                    <h3 class="font-serif text-lg text-brand-maroon font-bold">Hardwood Selection & Air Seasoning</h3>
                    <p class="text-xs text-brand-gold-dark font-bold uppercase tracking-wider">Oak, Teak & walnut</p>
                    <p class="text-sm text-brand-charcoal/70 leading-relaxed font-light">
                        We source sustainably grown logs of high-density Teak, Oak, and American Walnut. The timber is air-seasoned naturally for months to ensure the wood stabilizes and retains its moisture content, preventing panels from warping or cracking.
                    </p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="flex flex-col md:flex-row gap-8 items-start relative">
                <div class="flex-shrink-0 w-12 h-12 bg-brand-maroon text-brand-cream rounded-full flex items-center justify-center font-serif text-lg font-bold shadow-md z-10">02</div>
                <div class="bg-white p-6 rounded-lg border border-brand-cream-dark/40 shadow-sm flex-grow space-y-2">
                    <h3 class="font-serif text-lg text-brand-maroon font-bold">Hand-Carving & Sanding</h3>
                    <p class="text-xs text-brand-gold-dark font-bold uppercase tracking-wider">Traditional chisel work</p>
                    <p class="text-sm text-brand-charcoal/70 leading-relaxed font-light">
                        Artisans hand-carve details, mitre joints, and drawers. Each box is then systematically hand-sanded with increasing grids of sandpaper to guarantee a finish that feels as soft as silk to the fingertips.
                    </p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="flex flex-col md:flex-row gap-8 items-start relative">
                <div class="flex-shrink-0 w-12 h-12 bg-brand-maroon text-brand-cream rounded-full flex items-center justify-center font-serif text-lg font-bold shadow-md z-10">03</div>
                <div class="bg-white p-6 rounded-lg border border-brand-cream-dark/40 shadow-sm flex-grow space-y-2">
                    <h3 class="font-serif text-lg text-brand-maroon font-bold">Anti-Tarnish Velvet Fitting</h3>
                    <p class="text-xs text-brand-gold-dark font-bold uppercase tracking-wider">Plush Suede Interiors</p>
                    <p class="text-sm text-brand-charcoal/70 leading-relaxed font-light">
                        We construct individual slots, ring rolls, and dividers. Lined with premium velvet chemically treated to neutralize environmental sulphur gas, our boxes actively protect silver, gold, and pearls from discoloration.
                    </p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="flex flex-col md:flex-row gap-8 items-start relative">
                <div class="flex-shrink-0 w-12 h-12 bg-brand-maroon text-brand-cream rounded-full flex items-center justify-center font-serif text-lg font-bold shadow-md z-10">04</div>
                <div class="bg-white p-6 rounded-lg border border-brand-cream-dark/40 shadow-sm flex-grow space-y-2">
                    <h3 class="font-serif text-lg text-brand-maroon font-bold">Hardware Installation & Polishing</h3>
                    <p class="text-xs text-brand-gold-dark font-bold uppercase tracking-wider">Solid Brass Joints & Natural Oil</p>
                    <p class="text-sm text-brand-charcoal/70 leading-relaxed font-light">
                        Solid brass locking hardware and customized brass plates are detailed into place. The box receives a final massage with organic oils and natural beeswax, bringing out the wood grain's luxury contrast.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Environmental & Local Impact -->
<section class="py-20 bg-brand-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="order-2 lg:order-1 relative">
                <div class="rounded-lg overflow-hidden border border-brand-gold/30 shadow-xl relative z-10">
                    <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&q=80&w=800" alt="Beautiful finished box in home vanity" class="w-full h-[400px] object-cover">
                </div>
                <div class="absolute -top-6 -left-6 w-48 h-48 border-2 border-brand-gold rounded-lg -z-0"></div>
            </div>

            <div class="order-1 lg:order-2 space-y-6">
                <span class="text-brand-maroon uppercase tracking-widest text-xs font-bold font-sans">Crafting Responsibly</span>
                <h2 class="font-serif text-3xl sm:text-4xl text-brand-maroon leading-tight">Giving Back to the Forests We Source From</h2>
                <div class="w-16 h-0.5 bg-brand-gold"></div>
                <p class="text-sm text-brand-charcoal/80 leading-relaxed font-light">
                    We believe in circular design. Wood is a gift from nature, and we take our stewardship of resources seriously. For every single Keepsake Box sold, we fund the planting of one hardwood sapling in rural India through our partner NGOs, restoring local forest covers and supporting marginal farming communities.
                </p>
                <p class="text-sm text-brand-charcoal/80 leading-relaxed font-light">
                    Our wood is exclusively certified by forest conservation authorities, guaranteeing it is sourced from legal plantations. We also employ local artisans in rural carpentry pockets, ensuring legacy carving arts are passed to younger generations with honorable, fair wages.
                </p>
                <div class="pt-4">
                    <a href="{{ route('shop') }}" class="bg-brand-maroon hover:bg-brand-maroon-light text-brand-cream px-8 py-3.5 text-sm font-bold uppercase tracking-wider rounded transition-all duration-300 inline-block shadow-md">
                        Browse Our Creations
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
