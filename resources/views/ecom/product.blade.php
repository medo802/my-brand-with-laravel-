@include('ecom.layout.navbar')





   <!-- Main Content -->
    <main>
        <!-- Breadcrumb -->
        <section class="breadcrumb">
            <div class="container">
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb-list">
                        <li><a href="index.html">Home</a></li>
                        <li><a href="products.html">Products</a></li>
                        <li aria-current="page">{{$product->product_name}}</li>
                    </ol>
                </nav>
            </div>
        </section>

        <!-- Product Detail -->
        <section class="product-detail">
            <div class="container">
                <div class="product-layout">
                    <!-- Product Images -->
                    <div class="product-images">
                        <div class="product-hero">
                            <img src="{{asset('storage/images/'.$product->product_image)}}" alt="Premium Cotton T-Shirt - Front View" class="hero-image">
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="product-info">
                        <div class="product-header">
                            <span class="product-category">{{$product->category}}</span>
                            <h1 class="product-title">{{$product->product_name}}</h1>
                            <div class="product-rating">
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="rating-text">(24 reviews)</span>
                            </div>
                        </div>

                        <div class="product-price">
                            <span class="current-price">${{$product->product_price}}</span>
                            {{-- <span class="original-price">$69.99</span> --}}
                            <span class="discount-badge"> Sale {{$product->product_sale}}% </span>
                        </div>

                        <div class="product-description">
                            <p>Experience ultimate comfort with our Premium Cotton T-Shirt. Made from 100% organic cotton, this versatile piece features a modern fit and breathable fabric that keeps you cool throughout the day. Perfect for casual outings or layering under jackets.</p>
                        </div>

                        <div class="product-options">
                            <div class="option-group">
                                <label class="option-label">Size</label>
                                <div class="size-options">
                                    <button class="size-option" aria-label="Select size XS">XS</button>
                                    <button class="size-option" aria-label="Select size S">S</button>
                                    <button class="size-option active" aria-label="Select size M">M</button>
                                    <button class="size-option" aria-label="Select size L">L</button>
                                    <button class="size-option" aria-label="Select size XL">XL</button>
                                    <button class="size-option" aria-label="Select size XXL">XXL</button>
                                </div>
                                <a href="#" class="size-guide-link">Size Guide</a>
                            </div>

                            <div class="option-group">
                                <label class="option-label">Color</label>
                                <div class="color-options">
                                    <button class="color-option active" aria-label="Select black color" style="background-color: #000;"></button>
                                    <button class="color-option" aria-label="Select white color" style="background-color: #fff; border: 1px solid #ddd;"></button>
                                    <button class="color-option" aria-label="Select navy color" style="background-color: #000080;"></button>
                                    <button class="color-option" aria-label="Select gray color" style="background-color: #808080;"></button>
                                </div>
                            </div>

                            <div class="option-group">
                                <label class="option-label" for="quantity">Quantity</label>
                                <div class="quantity-selector">
                                    <button class="quantity-btn" aria-label="Decrease quantity">-</button>
                                    <input type="number" id="quantity" value="1" min="1" max="10" aria-label="Product quantity">
                                    <button class="quantity-btn" aria-label="Increase quantity">+</button>
                                </div>
                            </div>
                        </div>

                        <div class="product-actions">
                                     @if (Auth::guard('web')->check())


                           <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id"  value="{{$id}}">

                                 <button class="btn btn-primary btn-full">Add to Cart</button>
                        </form>




                            @else
                            <a href="/register" class="btn btn-primary btn-full">Register Or Login Firstly </a>
                            @endif
                            {{-- <button class="btn btn-secondary btn-large btn-full">Add to Wishlist</button> --}}
                        </div>

                        <div class="product-features">
                            <div class="feature">
                                <i class="fas fa-truck"></i>
                                <span>Free shipping on orders over $100</span>
                            </div>
                            <div class="feature">
                                <i class="fas fa-undo"></i>
                                <span>30-day return policy</span>
                            </div>
                            <div class="feature">
                                <i class="fas fa-shield-alt"></i>
                                <span>Secure checkout</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Product Details Tabs -->
        <section class="product-tabs">
            <div class="container">
                <div class="tabs">
                    <button class="tab-btn active" aria-label="View product description">Description</button>
                    <button class="tab-btn" aria-label="View product specifications">Specifications</button>
                    <button class="tab-btn" aria-label="View customer reviews">Reviews</button>
                    <button class="tab-btn" aria-label="View shipping information">Shipping</button>
                </div>

                <div class="tab-content">
                    <div class="tab-panel active">
                        <h3>{{$product->product_description}}</h3>
                        <p>Our Premium Cotton T-Shirt is crafted with attention to detail and quality. The fabric is carefully selected for its softness and durability, ensuring long-lasting comfort and style.</p>

                        <h4>Features:</h4>
                        <ul>
                            <li>100% organic cotton</li>
                            <li>Breathable and lightweight</li>
                            <li>Modern fit design</li>
                            <li>Pre-shrunk fabric</li>
                            <li>Machine washable</li>
                        </ul>

                        <h4>Care Instructions:</h4>
                        <p>Machine wash cold, tumble dry low. Do not bleach. Iron on low heat if needed.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Related Products -->
        <section class="related-products">
            <div class="container">
                <h2 class="section-title">You Might Also Like</h2>
                <div class="product-grid">
                    <article class="product-card">
                        <div class="product-image">
                            <img src="t-shirt.jpg" alt="Classic Polo Shirt" class="product-img">
                        </div>
                        <div class="product-content">
                            <span class="product-category">Polo Shirts</span>
                            <h3 class="product-title">Classic Polo Shirt</h3>
                            <div class="product-price">
                                <span class="current-price">$59.99</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </main>





@include('ecom.layout.footer')
