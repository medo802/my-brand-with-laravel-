@include('dashboard.layout.navbar')




   <!-- Order Details Content -->
            <div class="dashboard-content">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../index.html">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="index.html">Orders</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Order Details</li>
                    </ol>
                </nav>

                <!-- Order Header -->
                <section class="order-header mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h3 class="mb-2">Order #ORD-001</h3>
                                    <p class="text-muted mb-0">Placed on Today, 2:30 PM</p>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <span class="badge bg-success fs-6 px-3 py-2">Delivered</span>
                                    <div class="mt-2">
                                        <a href="edit.html?id=ORD-001" class="btn btn-outline-primary btn-sm me-2">
                                            <i class="fas fa-edit me-1"></i>Edit Order
                                        </a>
                                        <button class="btn btn-outline-secondary btn-sm">
                                            <i class="fas fa-print me-1"></i>Print Invoice
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="row">
                    <!-- Order Information -->
                    <div class="col-md-8">




                        <!-- Products Ordered -->
                        <section class="products-ordered mb-4">


                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-box me-2"></i>Products Ordered
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Price</th>
                                                    <th>Quantity</th>
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                @php
                                                    $totall = 0 ;
                                                @endphp

                                                @foreach ($products as $key => $value )

                                                  @php
                                                    $totall += $value->product->product_price * $value->quantity  ;
                                                @endphp


                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="{{asset('storage/images/'.$value->product->product_image)}}"
                                                                 alt="Product" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                            <div>
                                                                <h6 class="mb-1">{{$value->product->product_name}}</h6>
                                                                <small class="text-muted">{{$value->product->category}}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>${{$value->product->product_price}}</td>
                                                    <td>{{$value->quantity}}</td>
                                                    <td><strong>${{$value->product->product_price * $value->quantity }}</strong></td>
                                                </tr>

                                                @endforeach




                                            </tbody>
                                            <tfoot class="table-light">
                                                <tr>
                                                    <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                                    <td><strong>${{$totall}}</strong></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" class="text-end"><strong>Shipping:</strong></td>
                                                    <td><strong>$0.00</strong></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" class="text-end"><strong>Tax:</strong></td>
                                                    <td><strong>$5.00</strong></td>
                                                </tr>
                                                <tr class="table-active">
                                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                                    <td><strong class="fs-5">${{$totall + 5}}</strong></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </section>








                        <!-- Order Timeline -->
                        <section class="order-timeline mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-clock me-2"></i>Order Timeline
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="timeline">
                                        <div class="timeline-item completed">
                                            <div class="timeline-marker bg-success">
                                                <i class="fas fa-check"></i>
                                            </div>
                                            <div class="timeline-content">
                                                <h6 class="mb-1">Order Delivered</h6>
                                                <p class="text-muted mb-0">Today, 2:30 PM</p>
                                                <small class="text-muted">Package delivered to customer</small>
                                            </div>
                                        </div>
                                        <div class="timeline-item completed">
                                            <div class="timeline-marker bg-success">
                                                <i class="fas fa-check"></i>
                                            </div>
                                            <div class="timeline-content">
                                                <h6 class="mb-1">Out for Delivery</h6>
                                                <p class="text-muted mb-0">Today, 9:15 AM</p>
                                                <small class="text-muted">Package out for delivery</small>
                                            </div>
                                        </div>
                                        <div class="timeline-item completed">
                                            <div class="timeline-marker bg-success">
                                                <i class="fas fa-check"></i>
                                            </div>
                                            <div class="timeline-content">
                                                <h6 class="mb-1">Package Shipped</h6>
                                                <p class="text-muted mb-0">Yesterday, 3:45 PM</p>
                                                <small class="text-muted">Tracking number: TRK123456789</small>
                                            </div>
                                        </div>
                                        <div class="timeline-item completed">
                                            <div class="timeline-marker bg-success">
                                                <i class="fas fa-check"></i>
                                            </div>
                                            <div class="timeline-content">
                                                <h6 class="mb-1">Order Processed</h6>
                                                <p class="text-muted mb-0">Yesterday, 2:30 PM</p>
                                                <small class="text-muted">Order confirmed and processed</small>
                                            </div>
                                        </div>
                                        <div class="timeline-item completed">
                                            <div class="timeline-marker bg-success">
                                                <i class="fas fa-check"></i>
                                            </div>
                                            <div class="timeline-content">
                                                <h6 class="mb-1">Order Placed</h6>
                                                <p class="text-muted mb-0">Yesterday, 2:30 PM</p>
                                                <small class="text-muted">Order received from customer</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>






                    </div>

                    <!-- Sidebar Information -->
                    <div class="col-md-4">
                        <!-- Customer Information -->
                        <section class="customer-info mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-user me-2"></i>Customer Information
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div>
                                            <h6 class="mb-1"></h6>
                                            <small class="text-muted">Customer since 2023</small>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Email:</strong><br>
                                        <span class="text-muted">{{$customer->email}}</span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Phone:</strong><br>
                                        <span class="text-muted">+20 {{$customer->phone}}</span>
                                    </div>
                                    <div class="mb-0">
                                        <strong>Address:</strong><br>
                                        <span class="text-muted">{{$customer->Address}}</span>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Shipping Information -->
                        <section class="shipping-info mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-shipping-fast me-2"></i>Shipping Information
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-2">
                                        <strong>Method:</strong><br>
                                        <span class="text-muted">Standard Shipping (Free)</span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Tracking Number:</strong><br>
                                        <span class="text-muted">TRK123456789</span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Carrier:</strong><br>
                                        <span class="text-muted">FedEx Ground</span>
                                    </div>
                                    <div class="mb-0">
                                        <strong>Estimated Delivery:</strong><br>
                                        <span class="text-muted">2-3 business days</span>
                                    </div>
                                </div>
                            </div>
                        </section>
                        
                        <!-- Payment Information -->
                        <section class="payment-info mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-credit-card me-2"></i>Payment Information
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-2">
                                        <strong>Method:</strong><br>
                                        <span class="text-muted">Credit Card</span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Card:</strong><br>
                                        <span class="text-muted">**** **** **** 1234</span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Status:</strong><br>
                                        <span class="badge bg-success">Paid</span>
                                    </div>
                                    <div class="mb-0">
                                        <strong>Transaction ID:</strong><br>
                                        <span class="text-muted">TXN987654321</span>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../script.js"></script>
    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 30px;
        }
        .timeline-marker {
            position: absolute;
            left: -45px;
            top: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        .timeline-content {
            padding-left: 20px;
            border-left: 2px solid #e9ecef;
            padding-bottom: 20px;
        }
        .timeline-item:last-child .timeline-content {
            border-left: none;
        }
    </style>
</body>
</html>

