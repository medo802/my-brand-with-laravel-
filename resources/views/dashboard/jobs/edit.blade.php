@include("dashboard.layout.navbar")






<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="mb-0"> Edit Job</h1>
                    <a href="index.html" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Jobs
                    </a>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Job Information</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{route('job.update' , $job->id)}}" method="post">
                            @csrf
                            @method("PUT")
                            <div class="mb-3">
                                @error("jobtitle")
                                   <div class="alert alert-danger">{{$message}}</div>
                                @enderror
                                <label for="jobTitle" class="form-label">Job Title *</label>
                                <input type="text" class="form-control" id="jobTitle" name="jobtitle"  value="{{$job['jobtitle']}}">
                            </div>

                            <div class="mb-3">
                                 @error("department")
                                   <div class="alert alert-danger">{{$message}}</div>
                                @enderror
                                <label for="jobTitle" class="form-label">department *</label>
                                <input type="text" class="form-control" id="jobTitle" name="department" value="{{$job['department']}}" >
                            </div>

                            <div class="mb-3">
                                 @error("description")
                                   <div class="alert alert-danger">{{$message}}</div>
                                @enderror
                                <label for="description" class="form-label">Description *</label>
                                <textarea class="form-control" id="description" name="description" rows="4" > {{$job->description}} </textarea>
                                <div class="form-text">Provide a detailed description of the job responsibilities and
                                    requirements.</div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary me-md-2">
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i> Update Job
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

