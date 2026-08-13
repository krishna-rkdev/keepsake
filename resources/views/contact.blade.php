@extends('layouts.app')

@section('title', 'Contact Our Vanity Concierge | Keepsake Co.')

@section('content')
<div class="bg-brand-blush/40 py-10 border-b border-brand-cream-dark/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <span class="text-brand-maroon uppercase tracking-widest text-[10px] font-bold">Customer Concierge</span>
        <h1 class="font-serif text-3xl sm:text-4xl text-brand-maroon mt-1">Get in Touch</h1>
        <p class="text-xs sm:text-sm text-brand-charcoal/60 mt-2 font-light">Need personalized gifting advice or custom engraving design support? We are here to assist.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" x-data="contactForm()">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        
        <!-- Left: Contact Information Cards -->
        <div class="lg:col-span-5 space-y-6">
            <div class="border border-brand-cream-dark/50 bg-white rounded-lg p-8 space-y-6 shadow-sm relative">
                <div class="absolute inset-1 border border-brand-gold/15 pointer-events-none rounded"></div>
                
                <h3 class="font-serif text-2xl text-brand-maroon border-b border-brand-cream-dark/30 pb-3">Vanity Concierge</h3>
                
                <!-- Card Item 1: Phone & WhatsApp -->
                <div class="flex items-start space-x-4">
                    <div class="w-10 h-10 rounded-full bg-brand-blush text-brand-maroon flex items-center justify-center shrink-0">
                        <i data-lucide="phone" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-brand-charcoal">Call or WhatsApp Support</h4>
                        <p class="text-sm text-brand-maroon font-bold mt-1">+91 99999 99999</p>
                        <p class="text-xs text-brand-charcoal/50 font-light mt-0.5">Mon to Sat: 10:00 AM – 7:00 PM IST</p>
                    </div>
                </div>

                <!-- Card Item 2: Email -->
                <div class="flex items-start space-x-4">
                    <div class="w-10 h-10 rounded-full bg-brand-blush text-brand-maroon flex items-center justify-center shrink-0">
                        <i data-lucide="mail" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-brand-charcoal">Email Inquiry</h4>
                        <p class="text-sm text-brand-maroon font-bold mt-1">support@keepsakeco.in</p>
                        <p class="text-xs text-brand-charcoal/50 font-light mt-0.5">We respond within 12 business hours.</p>
                    </div>
                </div>

                <!-- Card Item 3: Showroom Address -->
                <div class="flex items-start space-x-4">
                    <div class="w-10 h-10 rounded-full bg-brand-blush text-brand-maroon flex items-center justify-center shrink-0">
                        <i data-lucide="map-pin" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-brand-charcoal">Heritage Showroom</h4>
                        <p class="text-sm text-brand-charcoal/80 leading-relaxed font-light mt-1">
                            12A, Khader Nawaz Khan Road, <br>
                            Nungambakkam, Chennai, <br>
                            Tamil Nadu - 600006
                        </p>
                    </div>
                </div>
            </div>

            <!-- Gifting Guarantee Alert -->
            <div class="bg-brand-maroon text-brand-cream p-6 rounded-lg shadow-inner space-y-2">
                <h4 class="font-serif text-lg text-brand-gold font-bold">Custom Gifting Orders</h4>
                <p class="text-xs text-brand-cream/80 leading-relaxed font-light">
                    For corporate gifting, wholesale wedding favors, or highly detailed bulk customization (e.g. logo carving), please specify your target quantities and delivery dates. We offer bespoke pricing and custom gift boxing solutions.
                </p>
            </div>
        </div>

        <!-- Right: Interactive Contact Form -->
        <div class="lg:col-span-7 bg-white rounded-lg border border-brand-cream-dark/50 p-8 shadow-sm relative">
            <div class="absolute inset-1 border border-brand-gold/15 pointer-events-none rounded"></div>
            
            <h3 class="font-serif text-2xl text-brand-maroon border-b border-brand-cream-dark/30 pb-3 mb-6">Send a Message</h3>
            
            <form @submit.prevent="submitForm()" class="space-y-5">
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Name -->
                    <div class="space-y-1.5">
                        <label for="name" class="text-xs font-bold text-brand-charcoal">Your Full Name</label>
                        <input type="text" id="name" x-model="name" required class="w-full bg-[#FBF9F6] text-brand-charcoal text-xs px-3.5 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon focus:bg-white" placeholder="e.g. Sneha Patel">
                    </div>

                    <!-- Email -->
                    <div class="space-y-1.5">
                        <label for="email" class="text-xs font-bold text-brand-charcoal">Email Address</label>
                        <input type="email" id="email" x-model="email" required class="w-full bg-[#FBF9F6] text-brand-charcoal text-xs px-3.5 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon focus:bg-white" placeholder="e.g. sneha@example.com">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Phone Number -->
                    <div class="space-y-1.5">
                        <label for="phone" class="text-xs font-bold text-brand-charcoal">Phone Number</label>
                        <input type="tel" id="phone" x-model="phone" class="w-full bg-[#FBF9F6] text-brand-charcoal text-xs px-3.5 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon focus:bg-white" placeholder="e.g. 9876543210">
                    </div>

                    <!-- Subject/Category -->
                    <div class="space-y-1.5">
                        <label for="category" class="text-xs font-bold text-brand-charcoal">Inquiry Category</label>
                        <select id="category" x-model="category" class="w-full bg-[#FBF9F6] text-xs px-3 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon focus:bg-white text-brand-charcoal font-semibold">
                            <option value="Gifting Consultation">Gifting Advice / Consultations</option>
                            <option value="Custom Order Inquiry">Bespoke Engraving / Custom Sizes</option>
                            <option value="Shipping Status">Order Tracking / Shipping Questions</option>
                            <option value="Product Care & Help">Materials & Jewelry Care</option>
                        </select>
                    </div>
                </div>

                <!-- Message -->
                <div class="space-y-1.5">
                    <label for="message" class="text-xs font-bold text-brand-charcoal">Your Message</label>
                    <textarea id="message" x-model="message" required rows="5" class="w-full bg-[#FBF9F6] text-brand-charcoal text-xs px-3.5 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon focus:bg-white placeholder:text-gray-400" placeholder="Please describe how we can assist you with your luxury vanity boxes..."></button></textarea>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" class="w-full bg-brand-maroon hover:bg-brand-maroon-light text-brand-cream py-3.5 text-xs font-bold uppercase tracking-wider rounded transition-all duration-200 shadow-md flex items-center justify-center space-x-2">
                        <span x-show="!loading">Send Inquiry</span>
                        <span x-show="loading" class="flex items-center" x-cloak>
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Sending...
                        </span>
                    </button>
                </div>
            </form>
        </div>

    </div>

    <!-- Interactive Showroom Location Map Placeholder -->
    <div class="mt-16 space-y-4">
        <h3 class="font-serif text-2xl text-brand-maroon text-center sm:text-left">Locate Our Flagship Store</h3>
        <div class="border border-brand-gold/30 bg-white p-2.5 rounded-lg shadow-sm relative h-96 w-full overflow-hidden flex items-center justify-center">
            <!-- Simulated Google Map with elegant beige design style overlay -->
            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1524661135-423995f22d0b?auto=format&fit=crop&q=80&w=1200')] bg-cover bg-center opacity-25 filter sepia(40%) contrast(90%)"></div>
            <div class="absolute inset-0 bg-brand-maroon/5 pointer-events-none"></div>
            
            <div class="relative z-10 bg-brand-cream border border-brand-gold/40 p-6 rounded-lg text-center shadow-lg max-w-sm">
                <i data-lucide="map-pin" class="w-8 h-8 text-brand-maroon mx-auto mb-3"></i>
                <h4 class="font-serif text-lg text-brand-maroon font-bold">Keepsake Showroom</h4>
                <p class="text-xs text-brand-charcoal/70 leading-relaxed font-light mt-1.5">Nungambakkam, Chennai</p>
                <p class="text-[10px] text-brand-charcoal/50 font-light mt-1">Walk-ins welcome. Explore wood samples and customized engraving drafts live in person.</p>
                <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer" class="mt-4 inline-block bg-brand-maroon text-brand-cream text-[10px] font-bold uppercase tracking-wider px-4 py-2 rounded hover:bg-brand-maroon-light">
                    Open Google Maps
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function contactForm() {
        return {
            name: '',
            email: '',
            phone: '',
            category: 'Gifting Consultation',
            message: '',
            loading: false,

            submitForm() {
                this.loading = true;
                
                // Simulate network latency
                setTimeout(() => {
                    this.loading = false;
                    
                    // Dispatch notification toast
                    const bodyElement = document.querySelector('body');
                    if (bodyElement && bodyElement.__x && bodyElement.__x.$data) {
                        bodyElement.__x.$data.triggerToast("Thank you! Your message was sent to our concierge team. 💌", 'success');
                    } else {
                        alert("Thank you! Your message was sent to our concierge team.");
                    }

                    // Reset form fields
                    this.name = '';
                    this.email = '';
                    this.phone = '';
                    this.message = '';
                }, 1500);
            }
        }
    }
</script>
@endsection
