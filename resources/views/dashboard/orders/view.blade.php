@include('dashboard.layout.navbar')




<!-- Orders Content -->
<div class="dashboard-content">
    <!-- Orders Header -->
    <section class="orders-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-2">Order Management</h2>
                <p class="text-muted mb-0">Total Orders: <span class="badge bg-primary">1,247</span></p>
            </div>
            <a href="add.html" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Order
            </a>
        </div>
    </section>

    <!-- Order Statistics -->
    <section class="order-stats mb-4">
        <div class="row">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-1">Pending</h4>
                                <h2 class="mb-0">23</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-1">Processing</h4>
                                <h2 class="mb-0">45</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-cogs fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-1">Shipped</h4>
                                <h2 class="mb-0">67</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-shipping-fast fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-1">Delivered</h4>
                                <h2 class="mb-0">1,112</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Orders Table -->
    <section class="orders-table">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Products</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>




                           @php
                            $shownCustomers = [];
                          @endphp

                              @foreach ($carts as $cart )

                              @if ( ! in_array($cart->customer_id , $shownCustomers))

                                <tr>
                                <td><span class="">{{$cart->customer->id}}</span></td>



                                <td>
                                    <div class="customer-info">
                                        <span>{{$cart->customer->name}}</span>
                                    </div>
                                </td>



                                <td>
                                    <div>
                                            <a href="   " class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                                <td><strong>$89.99</strong></td>
                                <td><span class="">Delivered</span></td>
                                <td>Today, 2:30 PM</td>
                                <td>
                                    <div class="btn-group" role="group">

                                        <a href="edit.html?id=ORD-001" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>

                                  @php
                               $shownCustomers[] = $cart->customer_id;
                                   @endphp

                              @endif



                           @endforeach



                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Pagination -->
    <section class="pagination-section mt-4">
        <nav aria-label="Orders pagination">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">Next</a>
                </li>
            </ul>
        </nav>
    </section>
</div>
