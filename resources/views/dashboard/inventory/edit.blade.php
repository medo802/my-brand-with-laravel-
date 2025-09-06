@include('dashboard.layout.navbar')




<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="../index.html">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="index.html">Inventory</a></li>
        <li class="breadcrumb-item active"> Edit Item</li>
    </ol>
</nav>

<!-- Dashboard Content -->
<div class="dashboard-content">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-module">
                <div class="card-header">
                    <h5 class="mb-0">Inventory Item Details</h5>
                </div>
                <div class="card-body">
                    <form id="addInventoryForm" class="form-module" action="{{route('inventory.update' , $product->id)}}" method="post" enctype="multipart/form-data">

                        @csrf
                        @method('PUT')
                        <!-- Basic Information -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-module">
                                    <label for="itemName" class="form-label">Item Name *</label>
                                    <input type="text" class="form-control" id="itemName"
                                        placeholder="Enter item name" name="name" value="{{$product->name}}">
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-module">
                                    <label for="category" class="form-label">Category *</label>
                                    <select class="form-select" id="category" name="category" >

                                        @foreach ($categories as $key => $value )

                                        <option value="{{$value->category_name}}">{{$value->category_name}}</option>

                                        @endforeach

                                    </select>
                                </div>
                            </div>
                            </div>
                        </div>


                          <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-module">
                                    <label for="itemName" class="form-label"> Brand *</label>
                                    <input type="text" class="form-control" id="itemName"
                                        placeholder="Enter Brand Item " name="brand" value="{{$product->brand}}">
                                </div>
                            </div>

                        </div>

                        <!-- Quantity and Units -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-module">
                                    <label for="quantity" class="form-label">Quantity *</label>
                                    <input type="number" class="form-control" id="quantity" name="quantity"
                                      placeholder="0" value="{{$product->quantity}}">
                                </div>
                            </div>

                        </div>

                        <!-- Pricing Information -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-module">
                                    <label for="unitPrice" class="form-label"> Price ($)</label>
                                    <input type="number" class="form-control" id="unitPrice" name="price"
                                         placeholder="0" value="{{$product->price}}">
                                </div>
                            </div>
                        </div>

                        <!-- Item Image -->
                        <div class="form-group-module">
                            <label class="form-label">Item Image</label>
                            <div class="file-input-module">
                                <input type="file" id="itemImage" name="image" accept="image/*">
                                <label for="itemImage" class="file-label">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <div>Click to upload image or drag and drop</div>
                                    <small class="text-muted">PNG, JPG, GIF up to 5MB</small>
                                </label>
                            </div>
                        </div>

                        <!-- Status and Options -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-module">
                                    <label class="form-label">Item Status</label>
                                    <div class="form-check-group">
                                        <div class="form-check form-check-module">
                                            <select name="status" id="">
                                                <option @checked($product->status == "1") value="1"> Active </option>
                                                <option @checked($product->status == "0") value="0"> InActive </option>
                                            </select>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions mt-4">
                            <button type="button" class="btn btn-secondary me-2">
                                <i class="fas fa-arrow-left"></i> Back to Inventory
                            </button>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Update Item
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../script.js"></script>
<script src="../modules.js"></script>
<script src="../config.js"></script>
{{-- <script>
        // Show/hide expiry date field based on checkbox
        document.getElementById('trackExpiry').addEventListener('change', function() {
            const expiryDateGroup = document.getElementById('expiryDateGroup');
            expiryDateGroup.style.display = this.checked ? 'block' : 'none';
        });

        // Calculate total value when quantity or unit price changes
        function calculateTotalValue() {
            const quantity = parseFloat(document.getElementById('quantity').value) || 0;
            const unitPrice = parseFloat(document.getElementById('unitPrice').value) || 0;
            const totalValue = quantity * unitPrice;
            document.getElementById('totalValue').value = totalValue.toFixed(2);
        }

        document.getElementById('quantity').addEventListener('input', calculateTotalValue);
        document.getElementById('unitPrice').addEventListener('input', calculateTotalValue);

        // Form submission
        document.getElementById('addInventoryForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Show loading state
            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Adding...';
            submitBtn.disabled = true;

            // Simulate API call
            setTimeout(() => {
                // Show success message
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-success alert-dismissible fade show';
                alertDiv.innerHTML = `
                    <i class="fas fa-check-circle"></i>
                    Inventory item added successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;

                const mainContent = document.querySelector('.main-content');
                mainContent.insertBefore(alertDiv, mainContent.firstChild);

                // Reset form
                e.target.reset();
                document.getElementById('expiryDateGroup').style.display = 'none';

                // Reset button
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;

                // Redirect after 2 seconds
                setTimeout(() => {
                    window.location.href = 'index.html';
                }, 2000);
            }, 1500);
        });
    </script> --}}
</body>

</html>
