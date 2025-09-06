@include("dashboard.layout.navbar")





            <!-- Add User Content -->
            <div class="dashboard-content">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../index.html">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="index.html"> Customer </a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add Customer </li>
                    </ol>
                </nav>

                <!-- Add User Form -->
                <section class="add-user-form">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-plus-circle me-2"></i> Customer Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="{{route('customer.store')}}" method="post">
                                @csrf
                                <div class="row">
                                    <!-- Basic Information -->
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    @error("name")
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                    <label for="firstName" class="form-label"> Name </label>
                                                    <input type="text" class="form-control" id="firstName" placeholder="Enter first name" name="name" value="{{old('name')}}">
                                                </div>
                                            </div>

                                        </div>

                                        <div class="mb-12">
                                            @error("email")
                                                <div class="alert alert-danger">{{$message}}</div>
                                            @enderror
                                            <label for="email" class="form-label">Email Address *</label>
                                            <input type="text" class="form-control" id="email" placeholder="Enter email address" name="email" value="{{old('email')}}">
                                        </div>


                                                    <div class="mb-12">
                                            @error("password")
                                                <div class="alert alert-danger">{{$message}}</div>
                                            @enderror
                                            <label for="password" class="form-label">password *</label>
                                            <input type="text" class="form-control" id="password" placeholder="Enter password " name="password" value="{{old('email')}}">
                                        </div>




                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    @error("role")
                                                         <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                    <label for="userRole" class="form-label">Role </label>
                                                    <select class="form-select" id="userRole" name="role">
                                                        <option value="customer">customer</option>

                                                    </select>
                                                </div>


                                                 <div class="mb-3">
                                                    @error("gender")
                                                       <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                    <label for="userRole" class="form-label"> gender </label>
                                                    <select class="form-select" id="userRole" name="gender">
                                                        <option value="male">male</option>
                                                        <option value="female">female</option>

                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    @error("phone")
                                                       <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                    <label for="phoneNumber" class="form-label">Phone Number</label>
                                                    <input type="text" class="form-control" id="phoneNumber" placeholder="Enter phone number" name="phone" value="{{old('phone')}}">
                                                </div>
                                            </div>

                                        </div>


                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    @error("num_of_purchases")
                                                       <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                    <label for="phoneNumber" class="form-label">Number Of Purchases</label>
                                                    <input type="text" class="form-control" id="phoneNumber" placeholder="Enter Number of purchases" name="num_of_purchases" value="{{old('num_of_purchases')}}">
                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                    <!-- Avatar Upload & Settings -->

                                </div>

                                <!-- Form Actions -->
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <hr>
                                        <div class="d-flex justify-content-between">
                                            <a href="index.html" class="btn btn-secondary">
                                                <i class="fas fa-arrow-left me-2"></i>Back to Customer
                                            </a>
                                            <div>
                                                <button type="button" class="btn btn-outline-primary me-2">
                                                    <i class="fas fa-save me-2"></i>Save as Draft
                                                </button>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-plus me-2"></i>Add Customer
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

