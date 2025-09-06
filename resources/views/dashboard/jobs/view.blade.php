@include("dashboard.layout.navbar")


<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="mb-0">Jobs Management</h1>
                    <a href="{{route('job.create')}}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add New Job
                    </a>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Jobs List</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Department</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($jobs as $key => $value )

                                    <tr>
                                        <td>{{$value->jobtitle}}</td>
                                        <td>{{$value->department}}</td>
                                        <td>{{$value->description}}</td>
                                        <td>
                                            <a href="{{route('job.edit' , $value->id)}}" class="btn btn-sm btn-outline-primary me-1">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                             <form action="{{route('job.destroy' , $value->id)}}" method="post">
                                                @csrf
                                                @method("DELETE")

                                                  <button href="#" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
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
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
