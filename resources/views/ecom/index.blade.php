@include('ecom.layout.navbar') ;








    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section class="hero" >
            <div class="container">
                <div class="hero-content" >
                    <h2 class="hero-title">Elevate Your Style</h2>
                    <p class="hero-subtitle">Discover premium clothing that defines contemporary elegance</p>
                    <a href="/products" class="btn btn-primary btn-large">Shop Collection</a>
                </div>
            </div>
        </section>

        <!-- Featured Categories -->
        <section class="categories">
            <div class="container">
                <h2 class="section-title">Shop by Category</h2>
                <div class="category-grid">
                    <div class="category-card">
                        <img src="{{asset('ecom/images/mens_category.jpg')}}" alt="Men's Collection" class="category-image">
                        <div class="category-content">
                            <h3>Men's Collection</h3>
                            <a href="/products" class="btn btn-secondary">Shop Now</a>
                        </div>
                    </div>

                    <div class="category-card">
                        <img src="{{asset('ecom/images/womans_category (2).jpg')}}" alt="Women's Collection" class="category-image">
                        <div class="category-content">
                            <h3>Women's Collection</h3>
                            <a href="/products" class="btn btn-secondary">Shop Now</a>
                        </div>
                    </div>

                    <div class="category-card">
                        <img src="{{asset('ecom/images/Access_category.jpg')}}" alt="Accessories" class="category-image">
                        <div class="category-content">
                            <h3>Accessories</h3>
                            <a href="/products" class="btn btn-secondary">Shop Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Products -->
        <section class="featured-products">
            <div class="container">
                <h2 class="section-title">Featured Products</h2>
                <div class="product-grid">

                    @foreach ($products as $key => $value )

                    <article class="product-card">
                        <div class="product-image">
                            <img src="{{asset('storage/images/'.$value->product_image)}}" alt="Premium Cotton T-Shirt" class="product-img">
                            <span class="product-badge new">Sale   {{$value->product_sale}}  %</span>
                        </div>
                        <div class="product-content">
                            <span class="product-category">{{$value->category}}</span>
                           <a href="details/{{$value->id}}"> <h3 class="product-title">{{$value->product_name}}</h3> </a>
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

                <div class="text-center">
                    <a href="/products" class="btn btn-secondary btn-large">View All Products</a>
                </div>
            </div>
        </section>

        <!-- Newsletter Section -->
        <section class="newsletter">
            <div class="container">
                <div class="newsletter-content">
                    <h2>Stay Updated</h2>
                    <p>Subscribe to our newsletter for exclusive offers and latest collections</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Enter your email" required aria-label="Email address">
                        <button type="submit" class="btn btn-primary">Subscribe</button>
                    </form>
                </div>
            </div>
        </section>
    </main>










@include('ecom.layout.footer')
