<?php

namespace App\Http\Controllers;
use App\Models\Employee;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function __construct(){
	}

	public function create_employee(){		
		return view('create');
	}
	
	public function edit($id){
		$get_employee= Employee::where('id',$id)
			->first();
		$data = [
			'data'=> $get_employee
		];
		return view('create',$data);
	}
	
	public function view_employee(Request $request){
		$get_employee = Employee::orderBy('id','desc')
						->get();
						
		if ($request->ajax()) {
            // Return raw data for your jQuery / DataTables script
            return response()->json([
                'status' => 'success',
                'data' => $get_employee
            ], 200);
        }
		return view('listing');
	}
	
	
	 public function delete_employee($id)
    {
	  
        $employee = Employee::findOrFail($id);
        
        // Soft delete by updating the status column flag
        $employee->is_active = 0;
        $employee->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Employee successfully removed from the active directory.'
        ], 200);
    
    }
	
	public function save_employee(Request $request){
		 // 1. Validate incoming form data based on your migration rules
        $validatedData = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'phone' 		=> 'nullable|string|max:20', 
            'dob'           => 'nullable|date',
            'department_id' => 'nullable|integer',
            'salary'        => 'nullable|numeric|between:0,99999999.99',
			 'image' 		=> 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB limit

        ]);
		
		$validatedData['is_active'] = $request->has('is_active') ? 1 : 0;

	    if ($request->hasFile('image')) {
            $file = $request->file('image');
            
            // Generate a secure unique filename
            $filename = time() . '_' . $file->getClientOriginalName();
            
            // Move file into your public folder under public/uploads/employees/
            $file->move(public_path('uploads/employees'), $filename);
            
            // Store relative path URL text into your array data stack
            $validatedData['image'] = 'uploads/employees/' . $filename;
        }
		
		  $id = $request->input('id');

        // 3. Eloquent executes an UPDATE if ID is found, or an INSERT if ID is null
        $employee = Employee::updateOrCreate(
            ['id' => $id], // 🔍 Match condition (The search array)
            $validatedData  // 💾 Values to insert or update (The data array)
        );


			return response()->json([
				'status' => 'success',
				'message' => 'Saved via Eloquent!',
				'id' => $employee->id
			]);
	}
}
