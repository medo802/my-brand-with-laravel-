@include('dashboard.layout.navbar')





<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="../index.html">Dashboard</a></li>
        <li class="breadcrumb-item active">Inventory</li>
    </ol>
</nav>

<!-- Dashboard Content -->

<div class="dashboard-content">
    <!-- Inventory Stats -->
    <section class="inventory-stats mb-4">
        <div class="row">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Total Items</h3>
                        <p class="stat-value">1,847</p>
                        <span class="stat-change positive">+45 <i class="fas fa-arrow-up"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Low Stock</h3>
                        <p class="stat-value">23</p>
                        <span class="stat-change negative">+5 <i class="fas fa-arrow-up"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Total Value</h3>
                        <p class="stat-value">$156,890</p>
                        <span class="stat-change positive">+$12,450 <i class="fas fa-arrow-up"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Pending Orders</h3>
                        <p class="stat-value">67</p>
                        <span class="stat-change positive">+12 <i class="fas fa-arrow-up"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Inventory Table -->
    <section class="inventory-table">
        <div class="card card-module">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Inventory Items</h5>
                <div class="table-actions">
                   <a href="{{route('inventory.create')}}" type="submit" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Product
                   </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-module">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Item Image</th>
                                <th>Item Name</th>
                                <th>Category</th>
                                <th>Quantity</th>
                                <th>brand</th>
                                <th>price</th>
                                <th>Status</th>
                                <th>Last Updated</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($products as $key => $value )

                            <tr>
                                <td>INV-{{$value->id}}</td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{asset('storage/images/'.$value->image)}}"
                                            alt="Cotton Fabric" class="rounded me-3" width="40px" height="40px">
                                        {{-- <div>
                                            <strong>{{$value->name}}</strong>
                                            <br><small class="text-muted">SKU: COT-001</small>
                                        </div> --}}
                                    </div>
                                </td>

                                <td><span class="">{{$value->name}}</span></td>



                                <td><span class="">{{$value->category}}</span></td>
                                <td>
                                    <span class="fw-bold">{{$value->quantity}}</span>

                                </td>
                                <td>{{$value->brand}}</td>
                                <td><span class="">{{$value->price}}$<span></td>
                                <td><span class="">{{$value->quantity  >= 1 ? "Valid" : "Invalid"}}</span></td>
                                <td> {{$value->updated_at}}</td>
                                <td>
                                    <a href="{{route('inventory.edit' , $value->id)}}" class="btn btn-edit btn-action btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                          @if ($value->quantity >= 1 )
                                    <a href="delete.html" class="btn btn-success btn-action btn-sm">
                                        <i class="fa-solid fa-plus"></i> Add To brand
                                    </a>
                                    @endif

                                    <form action="{{route('inventory.destroy' , $value->id)}}" method="post">
                                        @csrf
                                        @method('DELETE')
                                         <button class="btn btn-delete btn-action btn-sm">
                                        <i class="fas fa-trash"></i> Delete
                                         </button>
                                    </form>


                                </td>
                            </tr>

                            @endforeach



                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <nav aria-label="Inventory pagination" class="mt-4">
                    <ul class="pagination pagination-module justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#" data-page="1">1</a></li>
                        <li class="page-item"><a class="page-link" href="#" data-page="2">2</a></li>
                        <li class="page-item"><a class="page-link" href="#" data-page="3">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </section>
</div>

</main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../script.js"></script>
<script src="../modules.js"></script>
<script src="../config.js"></script>
</body>

</html>
