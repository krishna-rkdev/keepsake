@extends('layouts.app')

@section('title', 'Checkout Security | Keepsake Co.')

@section('content')
<div class="bg-brand-blush/40 py-10 border-b border-brand-cream-dark/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <h1 class="font-serif text-3xl text-brand-maroon">Secure Checkout</h1>
        <p class="text-xs text-brand-charcoal/60 mt-1 font-light">Complete your shipping and select a luxury payment route to finalize your order.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" x-data="checkoutPage()">
    
    <!-- Order Placement Confirmation Modal -->
    <div x-show="orderConfirmed" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" x-cloak>
        <div class="bg-brand-cream border border-brand-gold/30 p-8 rounded-lg shadow-2xl max-w-md w-full relative overflow-hidden text-center transition-all transform duration-300">
            <div class="absolute inset-2 border border-brand-gold/20 pointer-events-none rounded"></div>
            
            <i data-lucide="sparkles" class="w-12 h-12 text-brand-gold mx-auto mb-4 animate-bounce"></i>
            
            <h3 class="font-serif text-2xl text-brand-maroon">Order Confirmed!</h3>
            <p class="text-xs text-brand-gold font-bold uppercase tracking-widest mt-1">Thank you for choosing Keepsake Co.</p>
            
            <div class="bg-white border border-brand-cream-dark/50 p-4 rounded mt-5 space-y-2 text-xs text-left max-w-xs mx-auto">
                <div class="flex justify-between">
                    <span class="text-brand-charcoal/50">Order Reference:</span>
                    <span class="font-bold text-brand-maroon" x-text="orderId"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-brand-charcoal/50">Estimated Delivery:</span>
                    <span class="font-bold text-brand-charcoal">4 - 6 Business Days</span>
                </div>
                <div class="flex justify-between border-t border-brand-cream-dark/30 pt-2 font-semibold">
                    <span class="text-brand-charcoal">Total Amount Paid:</span>
                    <span class="text-brand-maroon font-bold" x-text="'₹' + Number(totals.grandTotal).toLocaleString()"></span>
                </div>
            </div>

            <p class="text-xs text-brand-charcoal/60 leading-relaxed mt-5 font-light">
                An order receipt and tracking link have been dispatched to your email. We are carefully packing your keepsakes to ensure safe transit.
            </p>

            <button type="button" @click="closeConfirmation()" class="w-full bg-brand-maroon hover:bg-brand-maroon-light text-brand-cream text-xs font-bold uppercase tracking-wider py-3.5 rounded mt-6 transition-colors shadow-md">
                Return to Home
            </button>
        </div>
    </div>

    <!-- Active Checkout Content -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        
        <!-- Forms Details (Left) -->
        <div class="lg:col-span-8 space-y-6">
            <form @submit.prevent="placeOrder()">
                
                <!-- Shipping Details -->
                <div class="border border-brand-cream-dark/50 bg-white rounded-lg p-6 sm:p-8 space-y-5 shadow-sm relative">
                    <div class="absolute inset-1 border border-brand-gold/15 pointer-events-none rounded"></div>
                    <h3 class="font-serif text-lg text-brand-maroon font-bold border-b border-brand-cream-dark/30 pb-3">1. Shipping Address</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-brand-charcoal">First Name</label>
                            <input type="text" required class="w-full bg-[#FBF9F6] text-brand-charcoal text-xs px-3.5 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon focus:bg-white" placeholder="e.g. Radhe">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-brand-charcoal">Last Name</label>
                            <input type="text" required class="w-full bg-[#FBF9F6] text-brand-charcoal text-xs px-3.5 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon focus:bg-white" placeholder="e.g. Krishna">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-brand-charcoal">Email Address</label>
                            <input type="email" required class="w-full bg-[#FBF9F6] text-brand-charcoal text-xs px-3.5 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon focus:bg-white" placeholder="e.g. radhe@example.com">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-brand-charcoal">Mobile Number</label>
                            <input type="tel" required class="w-full bg-[#FBF9F6] text-brand-charcoal text-xs px-3.5 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon focus:bg-white" placeholder="e.g. 9876543210">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-brand-charcoal">Address Line 1</label>
                        <input type="text" required class="w-full bg-[#FBF9F6] text-brand-charcoal text-xs px-3.5 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon focus:bg-white" placeholder="e.g. Apartment, Suite, House No.">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-brand-charcoal">Address Line 2 (Optional)</label>
                        <input type="text" class="w-full bg-[#FBF9F6] text-brand-charcoal text-xs px-3.5 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon focus:bg-white" placeholder="e.g. Landmark, Area locality">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-brand-charcoal">City</label>
                            <input type="text" required class="w-full bg-[#FBF9F6] text-brand-charcoal text-xs px-3.5 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon focus:bg-white" placeholder="e.g. Chennai">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-brand-charcoal">State</label>
                            <input type="text" required class="w-full bg-[#FBF9F6] text-brand-charcoal text-xs px-3.5 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon focus:bg-white" placeholder="e.g. Tamil Nadu">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-brand-charcoal">ZIP/PIN Code</label>
                            <input type="text" required class="w-full bg-[#FBF9F6] text-brand-charcoal text-xs px-3.5 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon focus:bg-white" placeholder="e.g. 600006">
                        </div>
                    </div>
                </div>

                <!-- Payment Methods Selector -->
                <div class="border border-brand-cream-dark/50 bg-white rounded-lg p-6 sm:p-8 space-y-5 shadow-sm relative mt-6" x-data="{ paymentMethod: 'razorpay' }">
                    <div class="absolute inset-1 border border-brand-gold/15 pointer-events-none rounded"></div>
                    <h3 class="font-serif text-lg text-brand-maroon font-bold border-b border-brand-cream-dark/30 pb-3">2. Payment Route</h3>
                    
                    <div class="space-y-3">
                        <!-- Razorpay -->
                        <label class="border p-4 rounded-lg flex items-start space-x-3 cursor-pointer transition-colors" :class="paymentMethod === 'razorpay' ? 'border-brand-maroon bg-brand-blush/35' : 'border-brand-cream-dark/50 hover:bg-brand-blush/10'">
                            <input type="radio" name="payment_opt" value="razorpay" x-model="paymentMethod" class="rounded-full text-brand-maroon focus:ring-brand-maroon border-gray-300 mt-0.5">
                            <div class="text-xs flex-grow">
                                <span class="font-bold text-brand-maroon">Razorpay (UPI, Card, Netbanking)</span>
                                <span class="block text-brand-charcoal/50 font-light mt-0.5">Pay securely via Indian UPI systems (GPay, PhonePe), credit cards, or net banking wallets.</span>
                            </div>
                        </label>

                        <!-- Stripe -->
                        <label class="border p-4 rounded-lg flex items-start space-x-3 cursor-pointer transition-colors" :class="paymentMethod === 'stripe' ? 'border-brand-maroon bg-brand-blush/35' : 'border-brand-cream-dark/50 hover:bg-brand-blush/10'">
                            <input type="radio" name="payment_opt" value="stripe" x-model="paymentMethod" class="rounded-full text-brand-maroon focus:ring-brand-maroon border-gray-300 mt-0.5">
                            <div class="text-xs flex-grow">
                                <span class="font-bold text-brand-maroon">Stripe Credit/Debit Card</span>
                                <span class="block text-brand-charcoal/50 font-light mt-0.5">Supports all international cards (Visa, MasterCard, Amex) with end-to-end tokenization.</span>
                            </div>
                        </label>

                        <!-- Cash on Delivery -->
                        <label class="border p-4 rounded-lg flex items-start space-x-3 cursor-pointer transition-colors" :class="paymentMethod === 'cod' ? 'border-brand-maroon bg-brand-blush/35' : 'border-brand-cream-dark/50 hover:bg-brand-blush/10'">
                            <input type="radio" name="payment_opt" value="cod" x-model="paymentMethod" class="rounded-full text-brand-maroon focus:ring-brand-maroon border-gray-300 mt-0.5">
                            <div class="text-xs flex-grow">
                                <span class="font-bold text-brand-maroon">Cash on Delivery (COD)</span>
                                <span class="block text-brand-charcoal/50 font-light mt-0.5">Pay in cash upon doorstep delivery. An additional ₹50 COD collection charge is applied.</span>
                            </div>
                        </label>
                    </div>

                    <!-- Place Order Button -->
                    <div class="pt-4 border-t border-brand-cream-dark/25">
                        <button type="submit" class="w-full bg-brand-maroon hover:bg-brand-maroon-light text-brand-cream py-4 text-xs font-bold uppercase tracking-wider rounded transition-all duration-200 shadow-md text-center flex items-center justify-center space-x-2">
                            <span x-show="!submitting">Place Order &bull; <span x-text="'₹' + Number(totals.grandTotal).toLocaleString()"></span></span>
                            <span x-show="submitting" class="flex items-center" x-cloak>
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Securing Order...
                            </span>
                        </button>
                    </div>
                </div>

            </form>
        </div>

        <!-- Sidebar Summary Review (Right) -->
        <aside class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-lg border border-brand-cream-dark/50 p-6 sm:p-8 space-y-6 shadow-sm relative">
                <div class="absolute inset-1 border border-brand-gold/15 pointer-events-none rounded"></div>
                
                <h3 class="font-serif text-lg text-brand-maroon border-b border-brand-cream-dark/30 pb-3">Review Items</h3>

                <!-- Cart List -->
                <div class="divide-y divide-brand-cream-dark/20 max-h-80 overflow-y-auto space-y-3.5 pr-2">
                    <template x-for="(item, idx) in cartItems" :key="item.id + '_' + idx">
                        <div class="flex items-center space-x-4 pt-3.5 first:pt-0">
                            <img :src="item.image" :alt="item.name" class="w-12 h-12 object-cover rounded border border-brand-cream-dark/50 shrink-0">
                            <div class="text-xs flex-grow min-w-0">
                                <h4 class="font-bold text-brand-charcoal truncate" x-text="item.name"></h4>
                                <div class="text-[10px] text-brand-charcoal/50">
                                    Qty: <span class="font-semibold text-brand-charcoal" x-text="item.quantity"></span>
                                    &bull; Size: <span class="uppercase text-brand-charcoal" x-text="item.options.size || 'Medium'"></span>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-brand-maroon shrink-0" x-text="'₹' + Number(item.price * item.quantity).toLocaleString()"></span>
                        </div>
                    </template>
                </div>

                <!-- Totals Breakdown -->
                <div class="border-t border-brand-cream-dark/30 pt-4 space-y-2.5 text-xs">
                    <div class="flex justify-between">
                        <span class="text-brand-charcoal/70">Subtotal</span>
                        <span class="font-semibold text-brand-charcoal" x-text="'₹' + Number(totals.subtotal).toLocaleString()"></span>
                    </div>
                    
                    <template x-if="totals.discount > 0">
                        <div class="flex justify-between text-emerald-600 font-semibold">
                            <span>Promo Discount</span>
                            <span x-text="'-₹' + Number(totals.discount).toLocaleString()"></span>
                        </div>
                    </template>

                    <div class="flex justify-between">
                        <span class="text-brand-charcoal/70">Shipping Method</span>
                        <span class="font-semibold text-brand-charcoal" x-text="totals.shipping === 0 ? 'FREE' : '₹' + totals.shipping"></span>
                    </div>

                    <div class="flex justify-between border-t border-brand-cream-dark/40 pt-3 text-sm font-serif font-bold text-brand-maroon">
                        <span>Grand Total</span>
                        <span x-text="'₹' + Number(totals.grandTotal).toLocaleString()"></span>
                    </div>
                </div>
            </div>
        </aside>

    </div>
</div>

<script>
    function checkoutPage() {
        return {
            cartItems: [],
            totals: {
                subtotal: 0,
                discount: 0,
                shipping: 0,
                grandTotal: 0
            },
            submitting: false,
            orderConfirmed: false,
            orderId: '',

            init() {
                // Load cart items to show side preview
                this.cartItems = JSON.parse(localStorage.getItem('keepsake_cart')) || [];
                
                // Read computed checkout data from localStorage
                const savedTotals = JSON.parse(localStorage.getItem('keepsake_checkout'));
                if (savedTotals) {
                    this.totals = savedTotals;
                } else {
                    // Fallback local calc
                    this.totals.subtotal = this.cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                    this.totals.shipping = this.totals.subtotal >= 1999 || this.totals.subtotal === 0 ? 0 : 150;
                    this.totals.grandTotal = this.totals.subtotal + this.totals.shipping;
                }

                setTimeout(() => {
                    if (window.lucide) lucide.createIcons();
                }, 50);
            },

            placeOrder() {
                this.submitting = true;
                
                // Generate a random Order Reference number
                const randomId = 'KS-' + Math.floor(100000 + Math.random() * 900000);
                this.orderId = randomId;

                setTimeout(() => {
                    this.submitting = false;
                    this.orderConfirmed = true;
                    
                    // Clear the cart
                    localStorage.removeItem('keepsake_cart');
                    localStorage.removeItem('keepsake_checkout');
                    
                    // Fire update event for navbar indicator
                    window.dispatchEvent(new Event('cart-updated'));
                }, 2000);
            },

            closeConfirmation() {
                this.orderConfirmed = false;
                window.location.href = "{{ route('home') }}";
            }
        }
    }
</script>
@endsection
