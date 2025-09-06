@include('ecom.layout.navbar')





  <!-- Main Content -->
    <main>
        <!-- Page Header -->
        <section class="page-header">
            <div class="container">
                <h1 class="page-title">Shopping Cart</h1>
                <p class="page-subtitle">Review your items and proceed to checkout</p>
            </div>
        </section>

        <!-- Cart Content -->
        <section class="cart-section">
            <div class="container">
                <div class="cart-layout">
                    <!-- Cart Items -->
                    <div class="cart-items">
                        <div class="cart-header">
                            <h2>Cart Items {{$num}}</h2>
                            <button class="btn btn-text">Clear All</button>
                        </div>

                           @php
                                $totall = 0
                            @endphp
                        @foreach ($cartItems as $key => $value )

                                @php
                                    $totall += $value->product->product_price * $value->quantity
                                @endphp

                        <div class="cart-item">
                            <div class="item-image">
                                <img src="{{asset('storage/images/'.$value->product->product_image)}}" alt="Premium Cotton T-Shirt" class="item-img">
                            </div>
                            <div class="item-details">
                                <h3 class="item-title">{{$value->product->product_name}}</h3>
                                <p class="item-brand">{{$value->product->brand}}</p>
                                <div class="item-options">
                                    <span class="item-size">Size: M</span>
                                    <span class="item-color">Color: Black</span>
                                </div>
                                <div class="item-price">
                                    <span class="current-price">${{$value->product->product_price}}</span>
                                    {{-- <span class="original-price">$69.99</span> --}}
                                </div>
                            </div>
                            <div class="item-quantity">
                                <label for="qty-1" class="quantity-label">Qty</label>
                                <div class="quantity-selector">
                                    <a href="/decrement/{{$value->id}}" class="quantity-btn" aria-label="Decrease quantity">-</a>
                                    <input type="number" id="qty-1" value="{{$value->quantity}}" aria-label="Quantity for Premium Cotton T-Shirt">
                                    <a href="/increment/{{$value->id}}" class="quantity-btn" aria-label="Increase quantity">+</a>
                                </div>
                            </div>
                            <div class="item-total">
                                <span class="total-price">${{$value->product->product_price *  $value->quantity  }}</span>
                            </div>



                            <a href="delete_cart/{{$value->id}}" class="remove-item" aria-label="Remove Premium Cotton T-Shirt from cart">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>

                        @endforeach

                        <!-- Continue Shopping -->
                        <div class="continue-shopping">
                            <a href="products.html" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i>
                                Continue Shopping
                            </a>
                        </div>
                    </div>

                    <!-- Cart Summary -->
                    <div class="cart-summary">
                        <div class="summary-header">
                            <h3>Order Summary</h3>
                        </div>

                        <div class="summary-content">
                            <div class="summary-row">
                                <span>Subtotal ( {{$num}} items)</span>
                                <span>${{$totall}}</span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping</span>
                                <span class="free-shipping">Free</span>
                            </div>
                            <div class="summary-row">
                                <span>Tax</span>
                                <span>$20.00</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total</span>
                                <span>${{$totall + 20 }}</span>
                            </div>
                        </div>

                        <div class="summary-actions">
                            <button class="btn btn-primary btn-large btn-full">Proceed to Checkout</button>
                            <button class="btn btn-secondary btn-full">Save for Later</button>
                        </div>

                        <!-- Promo Code -->
                        <div class="promo-code">
                            <h4>Have a Promo Code?</h4>
                            <div class="promo-input">
                                <input type="text" placeholder="Enter promo code" aria-label="Promo code">
                                <button class="btn btn-secondary">Apply</button>
                            </div>
                        </div>

                        <!-- Payment Methods -->
                        <div class="payment-methods">
                            <h4>We Accept</h4>
                            <div class="payment-icons">
                                <i class="fab fa-cc-visa" aria-label="Visa"></i>
                                <i class="fab fa-cc-mastercard" aria-label="Mastercard"></i>
                                <i class="fab fa-cc-amex" aria-label="American Express"></i>
                                <i class="fab fa-cc-paypal" aria-label="PayPal"></i>
                            </div>
                        </div>

                        <!-- Security Info -->
                        <div class="security-info">
                            <div class="security-item">
                                <i class="fas fa-lock"></i>
                                <span>Secure checkout</span>
                            </div>
                            <div class="security-item">
                                <i class="fas fa-shield-alt"></i>
                                <span>SSL encrypted</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Recently Viewed -->
        <section class="recently-viewed">
            <div class="container">
                <h2 class="section-title">Recently Viewed</h2>
                <div class="product-grid">

                      @foreach ($products as $key => $value )

                    <article class="product-card">
                        <div class="product-image">
                            <img src="{{asset('storage/images/'.$value->product_image)}}" alt="Classic Polo Shirt" class="product-img">
                        </div>
                        <div class="product-content">
                            <span class="product-category">{{$value->category}}</span>
                            <h3 class="product-title">{{$value->product_name}}</h3>
                            <div class="product-price">
                                <span class="current-price">${{$value->product_price}}</span>
                            </div>
                           @if (Auth::guard('web')->check())

                               <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $value->id }}">
                            <button type="submit" class="btn btn-primary btn-full">
                              Add to Cart
                            </button>
                        </form>

                            @else

                            <a href="/register"  class="btn btn-primary btn-full">
                              Login Or register firstly
                            </a>

                            @endif

                        </div>
                    </article>

                      @endforeach


                </div>
            </div>
        </section>
    </main>






@include('ecom.layout.footer')
