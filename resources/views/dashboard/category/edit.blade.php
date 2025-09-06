@include("dashboard.layout.navbar")




            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.html">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="categories.html">Categories</a></li>
                    <li class="breadcrumb-item active"> Edit Category</li>
                </ol>
            </nav>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0 text-primary">
                                    <i class="fas fa-folder-plus me-2"></i>Category Information
                                </h5>
                            </div>
                            <div class="card-body p-4">


                                <form class="needs-validation" action="{{route('category.update' , $category->id)}}" method="post" enctype="multipart/form-data" >
                                    @csrf
                                    @method('PUT')
                                    <!-- Category Name -->
                                    <div class="mb-4">
                                        @error('category_name')
                                            <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                        <label for="categoryName" class="form-label fw-semibold">
                                            Category Name <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            class="form-control form-control-lg"
                                            id="categoryName"
                                            name="category_name"
                                            placeholder="Enter category name"
                                            value="{{$category->category_name}}"
                                        >
                                        <div class="invalid-feedback">
                                            Please provide a category name.
                                        </div>
                                    </div>

                                    <!-- Short Description -->
                                    <div class="mb-4">
                                        @error('short_descripton')
                                           <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                        <label for="description" class="form-label fw-semibold">
                                            Short Description <span class="text-danger">*</span>
                                        </label>
                                        <textarea
                                            class="form-control"
                                            id="description"
                                            name="short_descripton"
                                            rows="3"
                                            placeholder="Brief description of the category"

                                        >{{$category->short_descripton}}</textarea>
                                        <div class="form-text">
                                            Keep it concise - this will appear on category cards.
                                        </div>
                                        <div class="invalid-feedback">
                                            Please provide a description.
                                        </div>
                                    </div>

                                    <!-- Image Upload -->
                                    <div class="mb-4">
                                        @error("category_image")
                                             <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                        <label for="categoryImage" class="form-label fw-semibold">
                                            Category Image
                                        </label>
                                        <div class="input-group">
                                            <input
                                                type="file"
                                                class="form-control"
                                                id="categoryImage"
                                                name="category_image"
                                                accept="image/*"
                                            >
                                            <button class="btn btn-outline-secondary" type="button" id="previewBtn">
                                                <i class="fas fa-eye me-2"></i>Preview
                                            </button>
                                        </div>
                                        <div class="form-text">
                                            Recommended: Square image, 200x200px or larger. JPG, PNG, or GIF.
                                        </div>
                                        <!-- Image Preview -->
                                        <div id="imagePreview" class="mt-3 d-none">
                                            <img id="previewImg" src="#" alt="Preview" class="img-thumbnail" style="max-width: 150px;">
                                        </div>
                                    </div>

                                    <!-- Form Actions -->
                                    <div class="d-grid gap-3 d-md-flex justify-content-md-end pt-3 border-top">
                                        <button type="button" class="btn btn-secondary btn-lg px-4">
                                            <i class="fas fa-times me-2"></i>Cancel
                                        </button>
                                        <button type="submit" class="btn btn-primary btn-lg px-4">
                                            <i class="fas fa-save me-2"></i> Update Category
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Help Section -->
                        <div class="card mt-4 border-0 bg-light">
                            <div class="card-body">
                                <h6 class="text-muted mb-3">
                                    <i class="fas fa-info-circle me-2"></i>Tips for creating categories
                                </h6>
                                <ul class="text-muted small mb-0">
                                    <li>Use clear, descriptive names that customers will understand</li>
                                    <li>Keep descriptions concise but informative</li>
                                    <li>Choose relevant images that represent the category well</li>
                                    <li>Consider how the category fits into your overall product structure</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../script.js"></script>
    {{-- <script>
        // Form validation
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();

        // Image preview functionality
        document.getElementById('categoryImage').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.classList.remove('d-none');
                }
                reader.readAsDataURL(file);
            } else {
                preview.classList.add('d-none');
            }
        });

        // Preview button functionality
        document.getElementById('previewBtn').addEventListener('click', function() {
            const fileInput = document.getElementById('categoryImage');
            if (fileInput.files.length > 0) {
                fileInput.dispatchEvent(new Event('change'));
            }
        });
    </script> --}}
</body>
</html>

