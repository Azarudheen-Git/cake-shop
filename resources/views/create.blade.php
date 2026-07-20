@extends('layout.main')
@section('title','Create Form')
@section('content')
<style>
	body {
		background-color: #f4f7f6;
	}
	.form-card {
		border: none;
		border-radius: 12px;
		box-shadow: 0 8px 24px rgba(0,0,0,0.05);
	}
	.form-control:focus, .form-select:focus {
		border-color: #4e73df;
		box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.15);
	}
</style>
	
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="card form-card p-4 p-md-5 bg-white">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-dark">Employee Information</h2>
                    <p class="text-muted small">Fill out the required fields to save the profile profile</p>
                </div>
			

                <!-- Form maps directly to your Laravel Store controller -->
                <form action="#" method="POST" id="employeeForm" enctype="multipart/form-data">
                    <input type="hidden" value="{{$data->id ?? '-1'}}" name="id">
                    <div class="row g-3">
                        <!-- Name Field -->
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold text-secondary">Full Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-person"></i></span>
                                <input type="text" value="{{$data->name ?? ''}}" class="form-control" id="name" name="name" placeholder="John Doe" required>
                            </div>
                        </div>

                        <!-- Email Field -->
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold text-secondary">Email Address <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" value="{{$data->email ?? ''}}"  class="form-control" id="email" name="email" placeholder="john.doe@company.com" required>
                            </div>
                        </div>

                        <!-- Phone Field (Nullable) -->
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold text-secondary">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-telephone"></i></span>
                                <input type="tel" class="form-control" value="{{$data->phone ?? ''}}"  id="phone" name="phone" placeholder="9876543210">
                            </div>
                        </div>

                        <!-- Date of Birth Field (Nullable) -->
                        <div class="col-md-6">
                            <label for="dob" class="form-label fw-semibold text-secondary">Date of Birth</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-calendar3"></i></span>
                                <input type="date" value="{{$data->dob ?? ''}}"  class="form-control" id="dob" name="dob">
                            </div>
                        </div>

                        <!-- Department Field (Nullable) -->
                        <div class="col-md-6">
                            <label for="department_id" class="form-label fw-semibold text-secondary">Department</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-building"></i></span>
                                <select class="form-select" id="department_id" name="department_id">
                                    <option value="">Select Department</option>
                                    <option value="1" @selected(($data?->department_id) == 1)  >Human Resources</option>
                                    <option value="2" @selected(($data?->department_id) == 2)>Engineering</option>
                                    <option value="3" @selected(($data?->department_id) == 3)>Finance</option>
                                </select>
                            </div>
                        </div>

                        <!-- Salary Field (Nullable INR Setup) -->
                        <div class="col-md-6">
                            <label for="salary" class="form-label fw-semibold text-secondary">Image</label>
                            <div class="input-group">
                                   <input type="file" name="image" id="imageInput" accept="image/*">
                            </div>
                        </div>
						
						<div class="col-md-6">
                            <label for="salary" class="form-label fw-semibold text-secondary">Salary (INR)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted">₹</span>
                                <input type="number" step="0.01" value="{{$data->salary ?? ''}}" class="form-control" id="salary" name="salary" placeholder="50000.00">
                            </div>
                        </div>
						
						

                        <!-- Is Active Field (Default 1 / Checkbox styling) -->
                        <div class="col-12 mt-4">
                            <div class="form-check form-switch p-3 bg-light rounded d-flex align-items-center justify-content-between">
                                <div class="ms-2">
                                    <label class="form-check-label fw-semibold text-dark d-block" for="is_active">Active Employment Status</label>
                                    <span class="text-muted small d-block">Toggle off if employee is on leave or inactive.</span>
                                </div>
                                <input class="form-check-input me-2 fs-4" type="checkbox" role="switch" id="is_active" name="is_active" value="1"  @checked(($data?->is_active) ==1)>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="col-12 text-end mt-4">
                            <button type="reset" class="btn btn-light px-4 py-2 me-2 border text-secondary fw-semibold">Cancel</button>
                            <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold shadow-sm">Save Employee</button>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
$(document).ready(function() {
    
    // Configure jQuery Validator
    $("#employeeForm").validate({
        // Define rules based on field 'name' attributes
        rules: {
            name: {
                required: true,
                minlength: 3
            },
            email: {
                required: true,
                email: true
            },
            salary: {
                number: true
            }
        },
        // Custom messaging overrides
        messages: {
            name: {
                required: "Please enter the employee's full name.",
                minlength: "Name must be at least 3 characters long."
            },
            email: {
                required: "An email address is required.",
                email: "Please enter a valid email address."
            }
        },
        // Bootstrap 5 dynamic validation styling integration
        errorClass: "is-invalid",
        validClass: "is-valid",
        errorElement: "div",
        errorPlacement: function(error, element) {
            error.addClass("invalid-feedback");
            if (element.parent('.input-group').length) {
                error.insertAfter(element.parent());
            } else {
                error.insertAfter(element);
            }
        },

        // Triggered only if all validation passes successfully
        submitHandler: function(form) {
            // Use FormData to compile text and binary image files safely
            var formData = new FormData(form);
			var csrfToken = $('meta[name="csrf-token"]').attr('content');
           

            // Fire AJAX request
            $.ajax({
                url:"{{ url('save_employee_form') }}",
                type: 'POST',
                data: formData,
                processData: false, // Prevents jQuery from converting data into string layouts
                contentType: false, // Tells jQuery not to set a contentType header automatically
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Pass the Laravel security token
                },
                beforeSend: function() {
                    // Disable submission button to prevent double-clicks
                    $('button[type="submit"]').prop('disabled', true).text('Saving Data...');
                },
                success: function(response) {
                    // Generate a dynamic success alert box at the top of the form
                    var successAlert = `
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> <strong>Success!</strong> Employee profile saved successfully.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `;
                    
                    $("#employeeForm").before(successAlert);
                    form.reset(); // Clear form values
                    $(".form-control").removeClass('is-valid is-invalid'); // Reset outline states
                },
                error: function(xhr, status, error) {
                    // Fetch validation or exception errors from Laravel framework response
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred while saving.';
                    
                    var errorAlert = `
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>Error!</strong> ${errorMessage}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `;
                    $("#employeeForm").before(errorAlert);
                },
                complete: function() {
                    // Re-enable submission controls
                    $('button[type="submit"]').prop('disabled', false).text('Save Employee');
					window.location.href="{{ url('listing')}}";
                }
            });
        }
    });
});

</script>



@endsection

