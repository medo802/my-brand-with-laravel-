@include('dashboard.layout.navbar')




<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="../index.html">Dashboard</a></li>
        <li class="breadcrumb-item active">Categories</li>
    </ol>
</nav>

<!-- Dashboard Content -->
<div class="dashboard-content">
    <!-- Categories Header -->
    <section class="categories-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-2">Product Categories</h2>
                <p class="text-muted mb-0">Total Categories: <span class="badge bg-primary">8</span></p>
            </div>
            <a href="{{route('category.create')}}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Category
            </a>
        </div>
    </section>

    <!-- Categories Grid -->
    <section class="categories-grid">
        <div class="row g-4">

               @foreach ($categories as $key => $value )


            <!-- Category Card 2 -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="category-card card h-100">
                    <div class="card-body text-center p-4">
                        <div class="category-thumbnail mb-3">
                            {{-- <i class="fas fa-tshirt text-primary"></i> --}}
                            <img src="{{asset('storage/category_images/'.$value->category_image)}}" alt="" width="100%" height="100%">
                        </div>
                        <h5 class="card-title fw-bold mb-2">{{$value->category_name}}</h5>
                        <p class="card-text text-muted small mb-3">{{$value->short_descripton}}</p>
                        <div class="badge bg-primary-subtle text-primary mb-3"> 18 products</div>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{route('category.edit' , $value->id)}}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                              <form action="{{route('category.destroy' , $value->id)}}" method="post">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                              </form>
                        </div>
                    </div>
                </div>
            </div>

               @endforeach


        </div>
    </section>
</div>
</main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../script.js"></script>
</body>

</html>
