@include("dashboard.layout.navbar")




  <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.html">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.html">Staff</a></li>
                    <li class="breadcrumb-item active">Delete Staff</li>
                </ol>
            </nav>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <!-- Warning Alert -->
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Warning:</strong> This action cannot be undone. Deleting this staff member will permanently remove them from the system and terminate their access.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>

                        <!-- Staff Member Details Card -->
                        <div class="card card-module mb-4">
                            <div class="card-header bg-danger text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-user-times"></i> Delete Staff Member
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 text-center">
                                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop&crop=face" alt="John Smith" class="img-thumbnail mb-3">
                                    </div>
                                    <div class="col-md-8">
                                        <h6 class="text-danger">Staff member to be deleted:</h6>
                                        <h4>John Smith</h4>

                                        <div class="row mt-3">
                                            <div class="col-6">
                                                <strong>Employee ID:</strong><br>
                                                <span class="text-muted">EMP-001</span>
                                            </div>
                                            <div class="col-6">
                                                <strong>Role:</strong><br>
                                                <span class="badge bg-primary">Sales Manager</span>
                                            </div>
                                        </div>

                                        <div class="row mt-2">
                                            <div class="col-6">
                                                <strong>Department:</strong><br>
                                                <span class="text-muted">Sales</span>
                                            </div>
                                            <div class="col-6">
                                                <strong>Hire Date:</strong><br>
                                                <span class="text-muted">January 15, 2020</span>
                                            </div>
                                        </div>

                                        <div class="row mt-2">
                                            <div class="col-6">
                                                <strong>Email:</strong><br>
                                                <span class="text-muted">john.smith@medobrand.com</span>
                                            </div>
                                            <div class="col-6">
                                                <strong>Status:</strong><br>
                                                <span class="badge bg-success">Active</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Impact Analysis -->
                        <div class="card card-module mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-chart-line"></i> Impact Analysis
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-warning">Potential Issues:</h6>
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-exclamation-circle text-warning me-2"></i>Active sales accounts may be affected</li>
                                            <li><i class="fas fa-exclamation-circle text-warning me-2"></i>Team management responsibilities need reassignment</li>
                                            <li><i class="fas fa-exclamation-circle text-warning me-2"></i>Performance metrics will show gaps</li>
                                            <li><i class="fas fa-exclamation-circle text-warning me-2"></i>Client relationships may be disrupted</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="text-info">Recommendations:</h6>
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check-circle text-info me-2"></i>Reassign active accounts to other team members</li>
                                            <li><i class="fas fa-check-circle text-info me-2"></i>Update team structure and reporting lines</li>
                                            <li><i class="fas fa-check-circle text-info me-2"></i>Notify clients about account changes</li>
                                            <li><i class="fas fa-check-circle text-info me-2"></i>Backup important data and communications</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Confirmation Form -->
                        <div class="card card-module">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-shield-alt"></i> Confirmation Required
                                </h6>
                            </div>
                            <div class="card-body">
                                <form id="deleteStaffForm">
                                    <div class="form-group-module mb-3">
                                        <label for="deleteReason" class="form-label">Reason for Termination *</label>
                                        <select class="form-select" id="deleteReason" name="deleteReason" required>
                                            <option value="">Select a reason</option>
                                            <option value="resignation">Voluntary Resignation</option>
                                            <option value="termination">Performance Termination</option>
                                            <option value="layoff">Company Layoff</option>
                                            <option value="contract-end">Contract End</option>
                                            <option value="retirement">Retirement</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>

                                    <div class="form-group-module mb-3">
                                        <label for="terminationDate" class="form-label">Termination Date *</label>
                                        <input type="date" class="form-control" id="terminationDate" name="terminationDate" required>
                                    </div>

                                    <div class="form-group-module mb-3">
                                        <label for="deleteNotes" class="form-label">Additional Notes</label>
                                        <textarea class="form-control" id="deleteNotes" name="deleteNotes" rows="3" placeholder="Provide additional context for this termination"></textarea>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="confirmDelete" name="confirmDelete" required>
                                        <label class="form-check-label" for="confirmDelete">
                                            I understand that this action cannot be undone and I have verified that this staff member should be terminated
                                        </label>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="notifyHR" name="notifyHR" checked>
                                        <label class="form-check-label" for="notifyHR">
                                            Notify HR department about this termination
                                        </label>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="revokeAccess" name="revokeAccess" checked>
                                        <label class="form-check-label" for="revokeAccess">
                                            Immediately revoke system access and permissions
                                        </label>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="backupData" name="backupData" checked>
                                        <label class="form-check-label" for="backupData">
                                            Backup important data and communications before deletion
                                        </label>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="form-actions mt-4">
                                        <button type="button" class="btn btn-secondary me-2" onclick="window.location.href='index.html'">
                                            <i class="fas fa-arrow-left"></i> Cancel
                                        </button>
                                        <button type="submit" class="btn btn-danger" id="deleteBtn" disabled>
                                            <i class="fas fa-user-times"></i> Terminate Staff Member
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
    <script src="{{asset('dash')}}/script.js"></script>
    <script src="{{asset('dash')}}/modules.js"></script>
    <script src="{{asset('dash')}}/config.js"></script>
    {{-- <script>
        // Set default termination date to today
        document.getElementById('terminationDate').valueAsDate = new Date();

        // Enable/disable delete button based on confirmation checkbox
        document.getElementById('confirmDelete').addEventListener('change', function() {
            const deleteBtn = document.getElementById('deleteBtn');
            deleteBtn.disabled = !this.checked;
        });

        // Form submission
        document.getElementById('deleteStaffForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const deleteBtn = document.getElementById('deleteBtn');
            const originalText = deleteBtn.textContent;

            // Show loading state
            deleteBtn.textContent = 'Terminating...';
            deleteBtn.disabled = true;

            // Simulate API call
            setTimeout(() => {
                // Show success message
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-success alert-dismissible fade show';
                alertDiv.innerHTML = `
                    <i class="fas fa-check-circle"></i>
                    Staff member "John Smith" has been successfully terminated.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;

                const mainContent = document.querySelector('.main-content');
                mainContent.insertBefore(alertDiv, mainContent.firstChild);

                // Reset button
                deleteBtn.textContent = originalText;
                deleteBtn.disabled = false;

                // Redirect after 3 seconds
                setTimeout(() => {
                    window.location.href = 'index.html';
                }, 3000);
            }, 2000);
        });

        // Show reason-specific fields
        document.getElementById('deleteReason').addEventListener('change', function() {
            const notesField = document.getElementById('deleteNotes');
            const reason = this.value;

            if (reason === 'resignation') {
                notesField.placeholder = 'Describe the resignation circumstances and any exit interview notes';
            } else if (reason === 'termination') {
                notesField.placeholder = 'Document the performance issues and termination process';
            } else if (reason === 'layoff') {
                notesField.placeholder = 'Explain the layoff circumstances and company restructuring';
            } else if (reason === 'contract-end') {
                notesField.placeholder = 'Detail the contract terms and end date';
            } else if (reason === 'retirement') {
                notesField.placeholder = 'Document retirement plans and handover process';
            } else if (reason === 'other') {
                notesField.placeholder = 'Please specify the reason for termination';
            } else {
                notesField.placeholder = 'Provide additional context for this termination';
            }
        });
    </script> --}}
</body>
</html>
