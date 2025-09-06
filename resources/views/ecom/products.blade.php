@include('ecom.layout.navbar')





  <main>
        <!-- Page Header -->
        <section class="page-header">
            <div class="container">
                <h1 class="page-title">Our Products</h1>
                <p class="page-subtitle">Discover our complete collection of premium clothing and accessories</p>
            </div>
        </section>

        <!-- Filters and Products -->
        <section class="products-section">
            <div class="container">
                <div class="products-layout">
                    <!-- Sidebar Filters -->
                    <aside class="filters-sidebar">
                        <div class="filter-group">
                            <h3>Categories</h3>
                            <ul class="filter-list">
                                <li><a href="/products" class="filter-link active">All Products</a></li>
                                @foreach ($categories  as $key => $value )

                                <li> <img src="{{asset('storage/category_images/'.$value->category_image)}}" alt="" width="20px" height="20px">  <a href="/filter_cat/{{$value->category_name}}" class="filter-link">{{$value->category_name}}</a></li>

                                @endforeach
                            </ul>
                        </div>

                        <div class="filter-group">
                            <h3>Price Range</h3>
                            <ul class="filter-list">
                                <li><a href="#" class="filter-link">Under $50</a></li>
                                <li><a href="#" class="filter-link">$50 - $100</a></li>
                                <li><a href="#" class="filter-link">$100 - $200</a></li>
                                <li><a href="#" class="filter-link">Over $200</a></li>
                            </ul>
                        </div>

                        <div class="filter-group">
                            <h3>Size</h3>
                            <ul class="filter-list">
                                <li><a href="#" class="filter-link">XS</a></li>
                                <li><a href="#" class="filter-link">S</a></li>
                                <li><a href="#" class="filter-link">M</a></li>
                                <li><a href="#" class="filter-link">L</a></li>
                                <li><a href="#" class="filter-link">XL</a></li>
                                <li><a href="#" class="filter-link">XXL</a></li>
                            </ul>
                        </div>
                    </aside>

                    <!-- Products Grid -->
                    <div class="products-main">
                        <div class="products-header">
                            <div class="products-count">
                                <span>Showing 12 products</span>
                            </div>

                        </div>

                        <div class="product-grid">


                            @foreach ($products as $key => $value )

                            <article class="product-card">
                                <div class="product-image">
                                    <img src="{{asset('storage/images/'.$value->product_image)}}" alt="Premium Cotton T-Shirt" class="product-img">
                                    <span class="product-badge new">{{$value->product_sale}} %</span>
                                </div>
                                <div class="product-content">
                                    <span class="product-category">{{$value->category}}</span>
                                    <h3 class="product-title"><a href="details/{{$value->id}}">{{$value->product_name }}</a></h3>
                                    <div class="product-price">
                                        <span class="current-price">${{$value->product_price}}</span>
                                    </div>
                                                              @if (Auth::guard('web')->check())


                           <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id"  value="{{$value->id}}">

                                 <button class="btn btn-primary btn-full">Add to Cart</button>
                        </form>




                            @else
                            <a href="/register" class="btn btn-primary btn-full">Register Or Login Firstly </a>
                            @endif
                                </div>
                            </article>
                            @endforeach


                        </div>

                        <!-- Pagination -->
                        <div class="pagination">
                            <a href="#" class="pagination-link active">1</a>
                            <a href="#" class="pagination-link">2</a>
                            <a href="#" class="pagination-link">3</a>
                            <a href="#" class="pagination-link">Next</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>




@include('ecom.layout.footer')
