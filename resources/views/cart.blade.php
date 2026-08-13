@extends('layouts.app')

@section('title', 'Shopping Cart | Keepsake Co.')

@section('content')
<div class="bg-brand-blush/40 py-10 border-b border-brand-cream-dark/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <h1 class="font-serif text-3xl text-brand-maroon">Your Shopping Cart</h1>
        <p class="text-xs text-brand-charcoal/60 mt-1 font-light">Review your curated luxury selections and options before securing checkout.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" x-data="cartScreen()">
    
    <!-- Empty Cart State -->
    <div x-show="cartItems.length === 0" class="text-center py-20 bg-white rounded-lg border border-brand-cream-dark/50 space-y-4" x-cloak>
        <i data-lucide="shopping-bag" class="w-16 h-16 text-brand-gold/40 mx-auto"></i>
        <h3 class="font-serif text-2xl text-brand-maroon">Your Vanity is Empty</h3>
        <p class="text-sm text-brand-charcoal/60 max-w-sm mx-auto font-light">You haven't selected any handcrafted jewelry organizers yet. Explore our collections to start your legacy chest.</p>
        <a href="{{ route('shop') }}" class="inline-block bg-brand-maroon text-brand-cream px-8 py-3 text-xs font-bold uppercase tracking-wider rounded mt-4 hover:bg-brand-maroon-light">
            Go to Shop
        </a>
    </div>

    <!-- Active Cart Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start" x-show="cartItems.length > 0">
        
        <!-- Cart Items Table (Left) -->
        <div class="lg:col-span-8 space-y-4">
            <div class="border border-brand-cream-dark/50 bg-white rounded-lg overflow-hidden shadow-sm">
                <!-- Table Headers -->
                <div class="hidden sm:grid grid-cols-12 bg-brand-blush/50 border-b border-brand-cream-dark/40 py-3.5 px-6 text-xs uppercase tracking-widest font-bold text-brand-maroon">
                    <div class="col-span-6">Item Selection</div>
                    <div class="col-span-2 text-center">Price</div>
                    <div class="col-span-2 text-center">Quantity</div>
                    <div class="col-span-2 text-right">Total</div>
                </div>

                <div class="divide-y divide-brand-cream-dark/30">
                    <template x-for="(item, index) in cartItems" :key="item.id + '_' + index">
                        <div class="p-6 grid grid-cols-1 sm:grid-cols-12 items-center gap-4 sm:gap-0">
                            
                            <!-- Product Image & Meta -->
                            <div class="col-span-12 sm:col-span-6 flex items-center space-x-4">
                                <img :src="item.image" :alt="item.name" class="w-20 h-20 object-cover rounded border border-brand-cream-dark/50 shrink-0">
                                <div class="space-y-1">
                                    <h4 class="font-serif text-base text-brand-maroon font-bold leading-tight" x-text="item.name"></h4>
                                    
                                    <!-- Selected Options Details -->
                                    <div class="text-[10px] text-brand-charcoal/60 space-y-0.5">
                                        <div>Size: <span class="font-semibold text-brand-charcoal uppercase" x-text="item.options.size || 'Medium'"></span></div>
                                        
                                        <!-- Personalization Display -->
                                        <template x-if="item.options.personalization">
                                            <div class="bg-brand-blush border border-brand-gold/20 px-2 py-0.5 rounded inline-block text-brand-maroon-light">
                                                <span>Custom: </span>
                                                <span class="font-semibold" x-text="'&ldquo;' + item.options.personalization.text + '&rdquo;'"></span>
                                                <span class="text-[9px]" x-text="'(' + item.options.personalization.font + ')'"></span>
                                            </div>
                                        </template>
                                    </div>

                                    <button type="button" @click="removeItem(index)" class="text-[10px] font-bold text-red-500 hover:text-red-700 uppercase tracking-wider flex items-center gap-1 pt-1">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Remove
                                    </button>
                                </div>
                            </div>

                            <!-- Unit Price -->
                            <div class="col-span-6 sm:col-span-2 sm:text-center flex justify-between sm:block text-xs">
                                <span class="sm:hidden font-bold text-brand-charcoal/50">Unit Price:</span>
                                <span class="font-semibold text-brand-charcoal" x-text="'₹' + Number(item.price).toLocaleString()"></span>
                            </div>

                            <!-- Quantity Selector -->
                            <div class="col-span-6 sm:col-span-2 flex justify-between sm:justify-center items-center text-xs">
                                <span class="sm:hidden font-bold text-brand-charcoal/50">Quantity:</span>
                                <div class="flex items-center border border-brand-cream-dark rounded bg-white py-1 px-2.5">
                                    <button type="button" @click="changeQty(index, -1)" class="text-brand-charcoal/60 p-0.5 font-bold">&minus;</button>
                                    <span class="px-3 font-semibold text-brand-charcoal" x-text="item.quantity"></span>
                                    <button type="button" @click="changeQty(index, 1)" class="text-brand-charcoal/60 p-0.5 font-bold">&plus;</button>
                                </div>
                            </div>

                            <!-- Item Total -->
                            <div class="col-span-12 sm:col-span-2 sm:text-right flex justify-between sm:block text-sm border-t sm:border-t-0 border-brand-cream-dark/20 pt-3 sm:pt-0">
                                <span class="sm:hidden font-bold text-brand-charcoal/50">Subtotal:</span>
                                <span class="font-bold text-brand-maroon" x-text="'₹' + Number(item.price * item.quantity).toLocaleString()"></span>
                            </div>

                        </div>
                    </template>
                </div>
            </div>

            <!-- Return shopping CTA -->
            <a href="{{ route('shop') }}" class="text-xs font-bold text-brand-maroon hover:text-brand-gold tracking-wider uppercase flex items-center gap-1 group py-2">
                <i data-lucide="chevron-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i> Continue Shopping
            </a>
        </div>

        <!-- Order Summary Card (Right) -->
        <aside class="lg:col-span-4 bg-white rounded-lg border border-brand-cream-dark/50 p-6 sm:p-8 space-y-6 shadow-sm relative">
            <div class="absolute inset-1 border border-brand-gold/15 pointer-events-none rounded"></div>
            
            <h3 class="font-serif text-xl text-brand-maroon border-b border-brand-cream-dark/30 pb-3">Order Summary</h3>
            
            <!-- Summary breakdown -->
            <div class="space-y-3.5 text-xs">
                <div class="flex justify-between">
                    <span class="text-brand-charcoal/70">Cart Subtotal</span>
                    <span class="font-bold text-brand-charcoal" x-text="'₹' + Number(subtotal).toLocaleString()"></span>
                </div>
                
                <!-- Promo code display -->
                <template x-if="discount > 0">
                    <div class="flex justify-between text-emerald-600 font-semibold bg-emerald-50 border border-emerald-100 p-2 rounded">
                        <span>Coupon KEEPSAKE10 (10% Off)</span>
                        <span x-text="'-₹' + Number(discount).toLocaleString()"></span>
                    </div>
                </template>

                <div class="flex justify-between">
                    <span class="text-brand-charcoal/70">Shipping fee</span>
                    <span class="font-bold text-brand-charcoal" x-text="shippingPrice === 0 ? 'FREE' : '₹' + shippingPrice"></span>
                </div>

                <div class="text-[10px] text-brand-charcoal/40 font-light border-t border-brand-cream-dark/20 pt-2" x-show="subtotal < 1999">
                    Add <span class="font-bold text-brand-maroon" x-text="'₹' + Number(1999 - subtotal).toLocaleString()"></span> more for FREE shipping!
                </div>
                
                <div class="flex justify-between text-sm border-t border-brand-cream-dark/40 pt-4">
                    <span class="font-bold text-brand-maroon font-serif text-base">Grand Total</span>
                    <span class="font-bold text-brand-maroon text-base font-serif" x-text="'₹' + Number(grandTotal).toLocaleString()"></span>
                </div>
            </div>

            <!-- Coupon Code Form -->
            <div class="border-t border-brand-cream-dark/30 pt-5 space-y-2">
                <label class="block text-xs font-bold text-brand-charcoal">Have a Luxury Code?</label>
                <div class="flex gap-2">
                    <input type="text" x-model="couponCode" placeholder="Enter coupon" class="w-full bg-[#FBF9F6] text-xs px-3.5 py-2.5 rounded border border-brand-cream-dark focus:outline-none focus:border-brand-maroon focus:bg-white uppercase tracking-wider font-semibold">
                    <button type="button" @click="applyCoupon()" class="bg-brand-maroon text-brand-cream hover:bg-brand-maroon-light text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded transition-colors shrink-0">Apply</button>
                </div>
            </div>

            <!-- Secure checkout route -->
            <div class="pt-2">
                <button type="button" @click="proceedToCheckout()" class="w-full bg-brand-maroon hover:bg-brand-maroon-light text-brand-cream py-4 text-xs font-bold uppercase tracking-wider rounded transition-all duration-200 shadow-md text-center">
                    Secure Checkout
                </button>
            </div>

            <!-- Small Trust statement -->
            <p class="text-[10px] text-brand-charcoal/50 leading-relaxed text-center font-light mt-1">
                🛡️ Secure Encrypted Payments. By continuing, you agree to Keepsake Co.\'s Terms and Shipping Policies.
            </p>
        </aside>

    </div>
</div>

<script>
    function cartScreen() {
        return {
            cartItems: [],
            couponCode: '',
            appliedCoupon: false,
            discount: 0,
            couponSuccess: false,
            
            init() {
                this.loadCart();
                // Listen to cart-updates to refresh local storage representation
                window.addEventListener('cart-updated', () => this.loadCart());
            },

            loadCart() {
                this.cartItems = JSON.parse(localStorage.getItem('keepsake_cart')) || [];
                // Re-evaluate discount if items changed
                this.calculateDiscount();
                
                setTimeout(() => {
                    if (window.lucide) lucide.createIcons();
                }, 50);
            },

            changeQty(index, amount) {
                if (index < 0 || index >= this.cartItems.length) return;
                
                this.cartItems[index].quantity += amount;
                if (this.cartItems[index].quantity <= 0) {
                    this.removeItem(index);
                    return;
                }

                localStorage.setItem('keepsake_cart', JSON.stringify(this.cartItems));
                window.dispatchEvent(new Event('cart-updated'));
            },

            removeItem(index) {
                this.cartItems.splice(index, 1);
                localStorage.setItem('keepsake_cart', JSON.stringify(this.cartItems));
                window.dispatchEvent(new Event('cart-updated'));
                
                const bodyElement = document.querySelector('body');
                if (bodyElement && bodyElement.__x && bodyElement.__x.$data) {
                    bodyElement.__x.$data.triggerToast("Item removed from your cart.", 'success');
                }
            },

            applyCoupon() {
                if (this.couponCode.trim().toUpperCase() === 'KEEPSAKE10') {
                    this.appliedCoupon = true;
                    this.calculateDiscount();
                    
                    const bodyElement = document.querySelector('body');
                    if (bodyElement && bodyElement.__x && bodyElement.__x.$data) {
                        bodyElement.__x.$data.triggerToast("Promo code 'KEEPSAKE10' applied successfully! 🎉", 'success');
                    } else {
                        alert("Promo code applied!");
                    }
                } else {
                    alert("Invalid promo code. Try 'KEEPSAKE10' for 10% off your vanity order!");
                }
            },

            calculateDiscount() {
                if (this.appliedCoupon) {
                    const currentSubtotal = this.subtotal;
                    this.discount = Math.round(currentSubtotal * 0.10);
                } else {
                    this.discount = 0;
                }
            },

            get subtotal() {
                return this.cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            },

            get shippingPrice() {
                if (this.subtotal === 0 || this.subtotal >= 1999) {
                    return 0;
                }
                return 150; // standard flat shipping across India
            },

            get grandTotal() {
                return this.subtotal - this.discount + this.shippingPrice;
            },

            proceedToCheckout() {
                // Save checkout data in localStorage to read inside checkout.blade.php
                const checkoutDetails = {
                    subtotal: this.subtotal,
                    discount: this.discount,
                    shipping: this.shippingPrice,
                    grandTotal: this.grandTotal,
                    appliedCoupon: this.appliedCoupon
                };
                localStorage.setItem('keepsake_checkout', JSON.stringify(checkoutDetails));
                
                // Redirect
                window.location.href = "{{ route('checkout') }}";
            }
        }
    }
</script>
@endsection
