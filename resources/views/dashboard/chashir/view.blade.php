<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cashier - Medo Brand Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Cashier Page Specific Styles */
        body {
            background: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .cashier-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .page-header {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .page-title {
            color: #2c3e50;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-title i {
            color: #3498db;
        }

        .page-subtitle {
            color: #7f8c8d;
            font-size: 1rem;
            margin-bottom: 0;
        }

        /* Search Section */
        .search-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .search-title {
            color: #2c3e50;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-title i {
            color: #3498db;
        }

        .search-inputs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .form-floating {
            margin-bottom: 0;
            width: 100% ;
        }

        .form-floating .form-control {
            border: 2px solid #ecf0f1;
            border-radius: 12px;
            padding: 1rem 1rem 0.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-floating .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .form-floating label {
            color: #7f8c8d;
            padding: 1rem 1rem 0.5rem;
        }

        /* Product Form Section */
        .product-form-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .form-title {
            color: #2c3e50;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-title i {
            color: #3498db;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-control, .form-select {
            border: 2px solid #ecf0f1;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            outline: none;
        }

        .btn-add-product {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-add-product:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(46, 204, 113, 0.3);
            color: white;
        }

        /* Products Table Section */
        .products-table-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .table-title {
            color: #2c3e50;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-title i {
            color: #3498db;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }

        .products-table th {
            background: #f8f9fa;
            color: #2c3e50;
            font-weight: 600;
            padding: 1rem;
            text-align: left;
            border-bottom: 2px solid #ecf0f1;
        }

        .products-table td {
            padding: 1rem;
            border-bottom: 1px solid #ecf0f1;
            color: #2c3e50;
        }

        .products-table tbody tr:hover {
            background: #f8f9fa;
            transition: all 0.3s ease;
        }

        .btn-remove {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .btn-remove:hover {
            background: #c0392b;
            transform: scale(1.05);
        }

        .total-row {
            background: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }

        /* Checkout Section */
        .checkout-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .checkout-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .summary-item {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
        }

        .summary-label {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .summary-value {
            color: #2c3e50;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .btn-checkout {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            justify-content: center;
        }

        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(52, 152, 219, 0.3);
            color: white;
        }

        .btn-checkout:disabled {
            background: #bdc3c7;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .cashier-container {
                padding: 1rem;
            }

            .search-inputs {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .products-table {
                font-size: 0.9rem;
            }

            .products-table th,
            .products-table td {
                padding: 0.75rem 0.5rem;
            }

            .checkout-summary {
                grid-template-columns: 1fr;
            }
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #7f8c8d;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #bdc3c7;
        }
    </style>
</head>
<body>
    <div class="cashier-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-cash-register"></i>
                Cashier Dashboard
            </h1>
            <p class="page-subtitle">Process sales and manage transactions</p>
        </div>

        <!-- Search Section -->
        <div class="search-section">
            <h3 class="search-title">
                <i class="fas fa-search"></i>
                Search Products
            </h3>

            <div class="search-inputs">
                <div class="form-floating">
                    <input type="text" class="form-control" id="searchProductName" placeholder="Search by product name">
                    <label for="searchProductName"><i class="fas fa-box me-2"></i>Product Name</label>
                    <ul class="dropdown-menu w-100" id="searchResults"></ul>
                </div>

                <div class="form-floating">
                    <input type="text" class="form-control" id="searchCategory" placeholder="Search by category">
                    <label for="searchCategory"><i class="fas fa-tags me-2"></i>Category</label>
                </div>
            </div>
        </div>

        <!-- Products Table Section -->
        <div class="products-table-section">
            <h3 class="table-title"><i class="fas fa-list"></i> Invoice Items</h3>
            <div id="productsTableContainer">


                <table class="products-table" id="productsTable">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Price ($)</th>
                            <th>Sale (%)</th>
                            <th>Brand</th>
                            <th>Quantity</th>
                            <th>Total ($)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach($items as $product)

                        <tr>
                            <td>{{ $product->product->product_name }}</td>
                            <td>{{ $product->product->product_price }}$</td>
                            <td>{{ $product->product->product_sale }}%</td>
                            <td>{{ $product->product->brand }}</td>
                            <td> <button class="btn btn-primary" id="plus" onclick="plus()">+</button>  <span id="quantity"> </span>   <button class="btn btn-danger" id="munis" onclick="mins()">-</button></td>
                            <td>{{ $product->product->price }}</td>
                            <td>
                                <button class="btn-remove">Remove</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- <div class="empty-state">
                    <i class="fas fa-shopping-cart"></i>
                    <h4>No products found in database</h4>
                </div> --}}
                {{-- @endif --}}
            </div>
        </div>

        <!-- Checkout Section -->
        <div class="checkout-section">
            <div class="checkout-summary">
                <div class="summary-item">
                    <div class="summary-label">Total Items</div>
                    <div class="summary-value" id="totalItems">0</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Subtotal</div>
                    <div class="summary-value" id="subtotal">$0.00</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Total Discount</div>
                    <div class="summary-value" id="totalDiscount">$0.00</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Grand Total</div>
                    <div class="summary-value" id="grandTotalSummary">$0.00</div>
                </div>
            </div>
            <button type="button" class="btn-checkout" id="checkoutBtn" disabled>
                <i class="fas fa-credit-card"></i>
                Finalize Invoice
            </button>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Search JS -->
    <script>
        const searchInput = document.getElementById("searchProductName");
        const searchResults = document.getElementById("searchResults");

        searchInput.addEventListener("keyup", async function() {
            let query = this.value.trim();

            if (query.length < 2) {
                searchResults.classList.remove("show");
                return;
            }

            let response = await fetch(`/cashir/search?q=${query}`);
            let data = await response.json();

            let html = "";
            if (data.length > 0) {
                data.forEach(product => {
                    html += `<li><a class="dropdown-item" href="#">${product.product_name}</a></li>`;
                });
            } else {
                html = `<li><span class="dropdown-item text-muted">No products found</span></li>`;
            }

            searchResults.innerHTML = html;
            searchResults.classList.add("show");
        });

        searchResults.addEventListener("click", function(e) {
            if (e.target.tagName === "A") {
                searchInput.value = e.target.textContent;
                searchResults.classList.remove("show");
            }
        });




    </script>
</body>
</html>
