@include("dashboard.layout.navbar")






            <!-- Products Content -->
            <div class="dashboard-content">
                <!-- Products Header -->
                <section class="products-header mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-2">Product Catalog</h2>
                            <p class="text-muted mb-0">Total Products: <span class="badge bg-primary">24</span></p>
                        </div>
                        <a href="{{route('product.create')}}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Product
                        </a>
                    </div>
                </section>

                <!-- Products Table -->
                <section class="products-table">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                            <th>Sale </th>
                                            <th>Edit/Delete</th>
                                            <th>Add to Invoice</th>
                                        </tr>
                                    </thead>
                                    <tbody>



                                    @foreach ($products as $key => $value )


                                        <tr>
                                            <td><span class="">{{++$key}}</span></td>
                                            <td>
                                                <img src="{{asset('storage/images/'.$value->product_image)}}"
                                                     alt="Product" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                            </td>
                                            <td>
                                                <div>
                                                    <h6 class="mb-1">{{$value->product_name}}</h6>
                                                    {{-- <small class="text-muted">SKU: TSH-001</small> --}}
                                                </div>
                                            </td>
                                            <td><span class=""> {{$value->category}}</span></td>
                                            <td><strong>${{$value->product_price}}</strong></td>
                                            <td>
                                                <span class="">{{$value->stock_quantity}}</span>
                                            </td>
                                            <td><span class="">{{$value->product_sale}}%</span></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{route('product.edit' , $value->id)}}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>

                                                   <form action="{{route('product.destroy' , $value->id)}}" method="post">
                                                    @csrf
                                                        @method('DELETE')
                                                         <button  class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i>
                                                         </button>

                                                   </form>
                                                </div>
                                            </td>
                                            <td>

        <form action="/invoice/add" method="POST">
            @csrf
            <input type="hidden" name="product_id" value="{{$value->id}}">
            <button type="submit" class="btn btn-success">
                Add to Invoice
            </button>
        </form>
                                            </td>
                                        </tr>
                                    @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Pagination -->
                <section class="pagination-section mt-4">
                    <nav aria-label="Products pagination">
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
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../script.js"></script>
</body>
</html>

