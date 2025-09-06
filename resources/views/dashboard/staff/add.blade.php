@include('dashboard.layout.navbar')





<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="../index.html">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="index.html">Staff</a></li>
        <li class="breadcrumb-item active">Add Staff</li>
    </ol>
</nav>

<!-- Dashboard Content -->
<div class="dashboard-content">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-module">
                <div class="card-header">
                    <h5 class="mb-0">Staff Member Information</h5>
                </div>
                <div class="card-body">
                    <form id="addStaffForm" class="form-module" action="{{route('staff.store')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <!-- Personal Information -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-module">
                                    @error("name")
                                     <div class="alert alert-danger">{{$message}}</div>
                                    @enderror
                                    <label for="firstName" class="form-label">First Name *</label>
                                    <input type="text" class="form-control" id="firstName" name="name"
                                        placeholder="Enter first name" name="name" value="{{old('name')}}">
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-module">
                                    @error("email")
                                     <div class="alert alert-danger">{{$message}}</div>
                                    @enderror
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        placeholder="Enter email address" name="email" value="{{old('email')}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-module">
                                    @error("phone")
                                    <div class="alert alert-danger">{{$message}}</div>
                                    @enderror
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                        placeholder="Enter phone number" name="phone" value="{{old('phone')}}">
                                </div>
                            </div>
                        </div>


                          <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-module">
                                    @error("password")
                                     <div class="alert alert-danger">{{$message}}</div>
                                    @enderror
                                    <label for="email" class="form-label"> Password *</label>
                                    <input type="text" class="form-control" id="email" name="password"
                                        placeholder="Enter Password " name="email" value="{{old('password')}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-module">
                                    @error("repassword")
                                    <div class="alert alert-danger">{{$message}}</div>
                                    @enderror
                                    <label for="phone" class="form-label"> RePassword </label>
                                    <input type="text" class="form-control" id="phone"
                                        placeholder="Enter Password " name="password_confirmation" value="{{old('repassword')}}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-module">
                                    @error("birthday")
                                       <div class="alert alert-danger">{{$message}}</div>
                                    @enderror
                                    <label for="dateOfBirth" class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" id="dateOfBirth"  name="birthday" value="{{old('birthday')}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-module">
                                    @error("gender")
                                         <div class="alert alert-danger">{{$message}}</div>
                                    @enderror
                                    <label for="gender" class="form-label">Gender</label>
                                    <select class="form-select" id="gender" name="gender">
                                        <option  value="" >Select gender</option>
                                        <option @selected(old('gender' == "male")) value="male">Male</option>
                                        <option @selected(old('gender' == "female")) value="female" >Female</option>
                                        <option @selected(old('gender' == "other")) value="other" >Other</option>
                                        <option @selected(old('gender' == "prefer-not-to-say")) value="prefer-not-to-say" >Prefer not to say</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Employment Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-module">
                                    @error("employeeId")
                                      <div class="alert alert-danger"></div>
                                    @enderror
                                    <label for="employeeId" class="form-label">Employee ID *</label>
                                    <input type="text" class="form-control" id="employeeId" name="employeeId"
                                         placeholder="Enter employee ID" value="{{old('employeeId')}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-module">
                                    @error("hireDate")
                                      <div class="alert alert-danger">{{$message}}</div>
                                    @enderror
                                    <label for="hireDate" class="form-label">Hire Date *</label>
                                    <input type="date" class="form-control" id="hireDate" name="hireDate" value="{{old('hireDate')}}" >
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-module">
                                    @error("role")
                                      <div class="alert alert-danger">{{$message}}</div>
                                    @enderror
                                    <label for="role" class="form-label">Job Role *</label>
                                    <select class="form-select" id="role" name="role" >
                                        <option value="">Select role</option>
                                        @foreach ($jobs as $key => $value )
                                             <option value="{{$value->jobtitle}}">{{$value->jobtitle}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-module">
                                    @error("department")
                                       <div class="alert alert-danger">{{$message}}</div>
                                    @enderror
                                    <label for="department" class="form-label">Department *</label>
                                    <select class="form-select" id="department" name="department" >
                                        <option  value="">Select department</option>
                                        @foreach ($jobs as $key => $value )
                                        <option value="{{$value->department}}">{{$value->department}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-module">
                                    @error("employmentType")
                                         <div class="alert alert-danger">{{$message}}</div>
                                    @enderror
                                    <label for="employmentType" class="form-label">Employment Type *</label>
                                    <select class="form-select" id="employmentType" name="employmentType" >
                                        <option value="">Select employment type</option>
                                        <option @selected(old('employmentType')== "full-time") value="full-time">Full Time</option>
                                        <option @selected(old('employmentType')== "part-time") value="part-time">Part Time</option>
                                        <option @selected(old('employmentType')== "contract") value="contract">Contract</option>
                                        <option @selected(old('employmentType')== "temporary") value="temporary">Temporary</option>
                                        <option @selected(old('employmentType')== "internship") value="internship">Internship</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-module">
                                    @error("salary")
                                       <div class="alert alert-danger">{{$message}}</div>
                                    @enderror
                                    <label for="salary" class="form-label">Base Salary ($)</label>
                                    <input type="number" class="form-control" id="salary" name="salary"
                                        min="0" step="0.01" placeholder="Enter base salary" value="{{old('salary')}}">
                                </div>
                            </div>
                        </div>

                        <!-- Address Information -->
                        <div class="form-group-module">
                            @error("address")
                                <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="2" placeholder="Enter full address">{{old('address')}}</textarea>
                        </div>


                        <!-- Profile Avatar -->
                        <div class="form-group-module">
                            @error("admin_image")
                                 <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                            <label class="form-label">Profile Avatar</label>
                            <div class="file-input-module">
                                <input type="file" id="profileAvatar" name="admin_image" accept="image/*">
                                <label for="profileAvatar" class="file-label">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <div>Click to upload image or drag and drop</div>
                                    <small class="text-muted">PNG, JPG, GIF up to 5MB</small>
                                </label>
                            </div>
                        </div>

                        <!-- Account Status and Permissions -->


                        <!-- Additional Information -->
                        <div class="form-group-module">
                            <label for="notes" class="form-label">Additional Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"
                                placeholder="Any additional information about the staff member"></textarea>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions mt-4">
                            {{-- <button type="button" class="btn btn-secondary me-2"
                                onclick="window.location.href='index.html'">
                                <i class="fas fa-arrow-left"></i> Back to Staff
                            </button>
                            <button type="button" class="btn btn-outline-primary me-2">
                                <i class="fas fa-save"></i> Save as Draft
                            </button> --}}
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Staff Member
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../script.js"></script>
<script src="../modules.js"></script>
<script src="../config.js"></script>
<script>
    // Form submission
//     document.getElementById('addStaffForm').addEventListener('submit', function(e) {
//         e.preventDefault();

//         // Show loading state
//         const submitBtn = e.target.querySelector('button[type="submit"]');
//         const originalText = submitBtn.textContent;
//         submitBtn.textContent = 'Adding...';
//         submitBtn.disabled = true;

//         // Simulate API call
//         setTimeout(() => {
//             // Show success message
//             const alertDiv = document.createElement('div');
//             alertDiv.className = 'alert alert-success alert-dismissible fade show';
//             alertDiv.innerHTML = `
//                     <i class="fas fa-check-circle"></i>
//                     Staff member added successfully!
//                     <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
//                 `;

//             const mainContent = document.querySelector('.main-content');
//             mainContent.insertBefore(alertDiv, mainContent.firstChild);

//             // Reset form
//             e.target.reset();

//             // Reset button
//             submitBtn.textContent = originalText;
//             submitBtn.disabled = false;

//             // Redirect after 2 seconds
//             setTimeout(() => {
//                 window.location.href = 'index.html';
//             }, 2000);
//         }, 1500);
//     });

//     // Auto-generate employee ID based on role and department
//     document.getElementById('role').addEventListener('change', function() {
//         const role = this.value;
//         const employeeIdField = document.getElementById('employeeId');

//         if (role && !employeeIdField.value) {
//             const prefix = role.substring(0, 3).toUpperCase();
//             const randomNum = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
//             employeeIdField.value = `EMP-${prefix}-${randomNum}`;
//         }
//     });
// </script>
</body>

</html>
