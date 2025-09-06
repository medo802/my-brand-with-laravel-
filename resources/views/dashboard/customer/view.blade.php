@include("dashboard.layout.navbar")




            <!-- Users Content -->
            <div class="dashboard-content">
                <!-- Users Header -->
                <section class="users-header mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-2">Customer  Accounts</h2>
                            <p class="text-muted mb-0">Total Customer: <span class="badge bg-primary">156</span></p>
                        </div>
                        <a href="{{route('customer.create')}}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Customer
                        </a>
                    </div>
                </section>

                <!-- Users Table -->
                <section class="users-table">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>gender</th>
                                            <th>Number of purchases</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($customers as $key => $value )

                                        <tr>


                                             <td>
                                                {{$value->id}}
                                             </td>

                                             <td>
                                                <div>
                                                    <h6 class="mb-1"> {{$value->name}}  </h6>
                                                    {{-- <small class="text-muted">Username: admin</small> --}}
                                                </div>
                                            </td>




                                             <td>
                                               <span> {{$value->phone}} </span>
                                            </td>


                                               <td>{{$value->email}}</td>

                                             <td>
                                               <span> {{$value->role}}  </span>
                                            </td>

                                            <td>
                                               <span> {{$value->gender}} </span>
                                            </td>

                                              <td>
                                               <span> {{$value->num_of_purchases}} </span>
                                            </td>


                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{route('customer.edit' , $value->id)}}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                     <form action="{{route('customer.destroy' , $value->id)}}" method="post">
                                                        @csrf
                                                        @method("DELETE")
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i>
                                                        </button>
                                                     </form>
                                                </div>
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
                    <nav aria-label="Users pagination">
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
