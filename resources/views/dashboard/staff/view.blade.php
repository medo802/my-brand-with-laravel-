

@include("dashboard.layout.navbar")





<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.html">Dashboard</a></li>
                    <li class="breadcrumb-item active">Staff</li>
                </ol>
            </nav>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Staff Stats -->
                <section class="staff-stats mb-4">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="stat-content">
                                    <h3>Total Staff</h3>
                                    <p class="stat-value">{{

                                          $staffCount 

                                        }}</p>
                                    <span class="stat-change positive">+2 <i class="fas fa-arrow-up"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="stat-content">
                                    <h3>Top Performers</h3>
                                    <p class="stat-value">8</p>
                                    <span class="stat-change positive">+1 <i class="fas fa-arrow-up"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                                <div class="stat-content">
                                    <h3>Total Sales</h3>
                                    <p class="stat-value">$89,450</p>
                                    <span class="stat-change positive">+$12,300 <i class="fas fa-arrow-up"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="stat-content">
                                    <h3>Avg. Rating</h3>
                                    <p class="stat-value">4.7</p>
                                    <span class="stat-change positive">+0.2 <i class="fas fa-arrow-up"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Staff Table -->
                <section class="staff-table">
                    <div class="card card-module">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Staff Members</h5>
                            <div class="table-actions">
                                 <a href="{{route('staff.create')}}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Staff Member
                        </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-module">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Employee</th>
                                            <th>Role</th>
                                            <th>Department</th>
                                            <th>Phone_Number</th>
                                            <th>Birthday</th>
                                            <th>Gender</th>
                                            <th>Performance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       @foreach ($staff as $key => $value )

                                        <tr>
                                            <td>{{++$key}}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{asset('storage/staff/'.$value->admin_image)}}" alt="John Smith" class="rounded-circle me-3" width="50" height="50">
                                                    <div>
                                                        <strong> {{$value->name}} </strong>
                                                        <br><small class="text-muted">{{$value->email}}</small>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>{{$value->role}}</td>
                                            <td>
                                                <span class="fw-bold">${{$value->salary}}</span>
                                                <br><small class="text-muted">This month</small>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">

                                                    <span class="">0{{$value->phone}}</span>
                                                </div>
                                            </td>

                                            <td>
                                                <span> {{$value->birthday}}</span>
                                            </td>
                                            <td>
                                                <span> {{$value->gender}}</span>
                                            </td>

                                            <td>
                                                <a href="{{route('staff.edit' , $value->id)}}" class="btn btn-edit btn-action btn-sm">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <form action="{{route('staff.destroy' , $value->id)}}" method="post">
                                                    @method("DELETE")
                                                    @csrf
                                                      <button href="" class="btn btn-delete btn-action btn-sm">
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
                            <nav aria-label="Staff pagination" class="mt-4">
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
    <script src="{{asset('dash')}}/script.js"></script>
    <script src="{{asset('dash')}}/modules.js"></script>
    <script src="{{asset('dash')}}/config.js"></script>
</body>
</html>
