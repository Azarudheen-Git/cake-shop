<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
     protected $table = 'employee';

    protected $fillable = [
        'name', 'email', 'phone', 'dob', 'department_id', 'salary', 'is_active','image'
    ];

	
	

}
