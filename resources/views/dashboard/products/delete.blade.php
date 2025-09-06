@include("dashboard.layout.navbar")




 <!-- Delete Product Content -->
            <div class="dashboard-content">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../index.html">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="index.html">Products</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Delete Product</li>
                    </ol>
                </nav>

                <!-- Delete Confirmation -->
                <section class="delete-confirmation">
                    <div class="row justify-content-center">
                        <div class="col-md-8 col-lg-6">
                            <div class="card border-danger">
                                <div class="card-header bg-danger text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-exclamation-triangle me-2"></i>Delete Product Confirmation
                                    </h5>
                                </div>
                                <div class="card-body text-center">
                                    <div class="mb-4">
                                        <i class="fas fa-exclamation-circle text-danger" style="font-size: 4rem;"></i>
                                    </div>

                                    <h4 class="text-danger mb-3">Are you sure you want to delete this product?</h4>

                                    <div class="product-info mb-4">
                                        <div class="row align-items-center">
                                            <div class="col-md-3">
                                                <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=100&h=100&fit=crop"
                                                     alt="Product" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                            </div>
                                            <div class="col-md-9 text-start">
                                                <h5 class="mb-2">Premium Cotton T-Shirt</h5>
                                                <p class="text-muted mb-1">SKU: TSH-001</p>
                                                <p class="text-muted mb-1">Category: Casual Wear</p>
                                                <p class="text-muted mb-0">Price: $29.99</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="alert alert-warning" role="alert">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Warning:</strong> This action cannot be undone. The product will be permanently removed from your catalog.
                                    </div>

                                    <div class="alert alert-info" role="alert">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Note:</strong> If this product has associated orders, you may need to handle them separately.
                                    </div>

                                    <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                                        <a href="index.html" class="btn btn-secondary me-md-2">
                                            <i class="fas fa-arrow-left me-2"></i>Cancel
                                        </a>
                                        <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                                            <i class="fas fa-trash me-2"></i>Delete Product
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../script.js"></script>
    <script>
        function confirmDelete() {
            if (confirm('Are you absolutely sure you want to delete this product? This action cannot be undone.')) {
                // Here you would typically make an API call to delete the product
                alert('Product deleted successfully!');
                window.location.href = 'index.html';
            }
        }
    </script>
</body>
</html>

