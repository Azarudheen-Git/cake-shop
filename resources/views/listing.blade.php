@extends('layout.main')

@section('title','listing')

@section('content')
<link href="https://cdn.datatables.net/2.3.8/css/dataTables.bootstrap4.css" rel="stylesheet">
<div class="container">
<table id="employeeTable" class="display table table-bordered" style="width:100%">
    <thead>
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Salary</th>
            <th>Status</th>
			<th>Action</th>
        </tr>
    </thead>
    <tbody>
        <!-- DataTables handles loading states automatically; leave tbody empty -->
    </tbody>
</table>
</div>

@endsection

@section('script')
<script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
	<script src="https://cdn.datatables.net/2.3.8/js/dataTables.bootstrap4.js"> </script>
<script>

	$(document).ready(function() {
    // Initialize the DataTable and save the instance reference to a variable
    var table = $('#employeeTable').DataTable({
        "ajax": {
            "url": "{{ url('listing') }}",
            "type": "GET",
            "dataSrc": "data" // Maps to the ['data' => $employees] array from your controller response
        },
        "columns": [
            { 
                "data": "image",
                "render": function(data, type, row) {
                    let imageSrc = data ? `{{ asset('') }}${data}` : 'https://placeholder.com';
                    return `<img src="${imageSrc}" width="50" height="50" style="border-radius: 50%; object-fit: cover;">`;
                }
            },
           {
				"data":"name",
				"render": function (data,type,row){
					return `<a href="{{url('edit')}}/${row.id}">${data}</a>`;
				}
			},
            { "data": "email" },
            { 
                "data": "phone",
                "defaultContent": "N/A" // Fallback if data is null
            },
            { 
                "data": "salary",
                "render": function(data) {
                    return `$${parseFloat(data || 0).toFixed(2)}`;
                }
            },
            { 
                "data": "is_active",
                "render": function(data) {
                    return data == 1 
                        ? '<span class="badge bg-success" style="color: white; font-weight: bold;">Active</span>' 
                        : '<span class="badge bg-danger" style="color: white; font-weight: bold;">Inactive</span>';
                }
            },
			{
				"data":"",
				"render": function (data,type,row){
					return `<button class="btn btn-sm btn-danger delete-employee-btn" data-id="${row.id}"> Delete</button>`;
				}
			}
        ],
        "order": [[1, "asc"]], // Sort alphabetically by Name on initial load
        "pageLength": 10 // Show 10 rows per page default
    });

    // Pro-Tip: Automatically reload this table after a successful Form creation submit
    // Place this line inside your existing employee creation AJAX success block:
    // table.ajax.reload();
});


 $(document).on('click', '.delete-employee-btn', function(e) {
        e.preventDefault();

        let employeeId = $(this).attr('data-id');
	
        let tableRow = $(this).closest('tr'); // Captures table row targeting wrapper references 
	var csrfToken = $('meta[name="csrf-token"]').attr('content');
           
        if (confirm("Are you absolutely sure you want to permanently delete this employee?")) {
            $.ajax({
                url: `{{ url('delete_employee') }}/${employeeId}`,
                type: "DELETE", // Maps directly against our specific backend route rules
                dataType: "json",
				   headers: {
                    'X-CSRF-TOKEN': csrfToken // Pass the Laravel security token
                },
                success: function(response) {
                    alert(response.message);
                    
                    // Option A: Smoothly fade out and remove the row from standard HTML tables
                    tableRow.fadeOut(500, function() { $(this).remove(); });

                    // Option B: If using jQuery DataTables, use this line instead:
                    // $('#employeeTable').DataTable().row(tableRow).remove().draw(false);
                },
                error: function(xhr) {
                    console.error("Deletion target execution failure processing:", xhr.responseText);
                    alert("System encountered a connection breakdown issue purging employee.");
                }
            });
        }
    });


</script>
@endsection

