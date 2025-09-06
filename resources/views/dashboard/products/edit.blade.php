@include("dashboard.layout.navbar")






<!-- Edit Product Content -->
            <div class="dashboard-content">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../index.html">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="index.html">Products</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Product</li>
                    </ol>
                </nav>

                <!-- Edit Product Form -->
                <section class="edit-product-form">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-edit me-2"></i>Edit Product Information
                            </h5>
                        </div>
                        <div class="card-body">
                          <form action="{{ route('product.update' , $product->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method("PUT")
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-8">
                            @error('product_name')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                            <div class="mb-3">
                                <label for="productName" class="form-label">Product Name *</label>
                                <input type="text" class="form-control" id="productName"
                                    placeholder="Enter product name" name="product_name" value="{{$product->product_name}}">
                            </div>

                            <div class="mb-3">
                                @error('product_description')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                                <label for="productDescription" class="form-label">Description</label>
                                <textarea class="form-control" id="productDescription" rows="4" placeholder="Enter product description"
                                    name="product_description" value="{{$product->product_description}}">{{$product->product_description}}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        @error('product_price')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                        <label for="productPrice" class="form-label">Price *</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" class="form-control" id="productPrice"
                                    placeholder="0.00" step="0.01" min="0" name="product_price" value="{{$product->product_price}}" >
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        @error('stock_quantity')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                        <label for="productStock" class="form-label">Stock Quantity *</label>
                                        <input type="number" class="form-control" id="productStock" placeholder="0"
                                            min="0" name="stock_quantity" value="{{$product->stock_quantity}}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        @error('category')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                        <label for="productCategory" class="form-label">Category *</label>
                                        <select class="form-select" id="productCategory" name="category">
                                            <option value="" >Select category</option>
                                            @foreach ($categories as $key => $value )

                                            <option value="{{$value->category_name}}">  {{$value->category_name}}  </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    @error('product_sale')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                    <div class="mb-3">
                                        <label for="productSKU" class="form-label">Product_sale</label>
                                        <input type="text" class="form-control" id="productSKU"
                                            placeholder="Enter Product Sale  " name="product_sale" value="{{$product->product_sale}}">
                                    </div>
                                </div>


                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        @error('brand')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                        <label for="productBrand" class="form-label">Brand</label>
                                        <input type="text" class="form-control" id="productBrand"
                                            placeholder="Enter brand name" name="brand" value="{{$product->brand}}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        @error('weight')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                        <label for="productWeight" class="form-label">Weight (kg)</label>
                                        <input type="number" class="form-control" id="productWeight"
                                          placeholder="0.00" step="0.01" min="0" name="weight" value="{{$product->weight}}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Image Upload -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                @error('product_image')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                                <label class="form-label">Product Images</label>
                                <div class="image-upload-area border rounded p-3 text-center">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-2">Drag & drop images here</p>
                                    <p class="text-muted small">or</p>
                                    <input type="file" class="form-control" id="productImages"
                                        accept="image/*" name="product_image">
                                    <small class="text-muted">Max 5 images, JPG/PNG up to 5MB each</small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Product Status</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name=""
                                        id="statusActive" value="active" checked>
                                    <label class="form-check-label" for="statusActive">
                                        Active
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name=""
                                        id="statusInactive" value="inactive">
                                    <label class="form-check-label" for="statusInactive">
                                        Inactive
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name=""
                                        id="statusDraft" value="draft">
                                    <label class="form-check-label" for="statusDraft">
                                        Draft
                                    </label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Additional Options</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="featuredProduct">
                                    <label class="form-check-label" for="featuredProduct">
                                        Featured Product
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="freeShipping">
                                    <label class="form-check-label" for="freeShipping">
                                        Free Shipping
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="onSale">
                                    <label class="form-check-label" for="onSale">
                                        On Sale
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="index.html" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Products
                                </a>
                                <div>
                                    <button type="button" class="btn btn-outline-primary me-2">
                                        <i class="fas fa-save me-2"></i>Save as Draft
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Update  Product
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../script.js"></script>
</body>
</html>

