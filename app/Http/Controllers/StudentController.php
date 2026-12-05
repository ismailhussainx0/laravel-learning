<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;

use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    // get register form view
    public function showRegisterForm(){
        return view('register');
    }

    // store Data from register form
    public function store(Request $request){

      $validatedData = $request->validate([
        'student_name' => 'required',
        'student_email' => 'required|email',
        'student_age' => 'required|numeric|min:18',
        'password' => 'required|min:5'
      ],[
        'student_name.required' => 'Please Enter your Name',
        'student_email.required' => 'Please Enter your Email',
        'student_email.email' => 'Please Enter a Valid Email Address',
        'student_age.required' => 'please Enter your Age',
        'student_age.min' => 'Age Must be 18 or Greater than 18',
        'password.required' => 'Password is required',
        'password.min' => 'password Must be 5 or Greater than 5 characters'
      ]);


      $student = Student::create([
        'name' => $validatedData['student_name'],
        'email' => $validatedData['student_email'],
        'age' => $validatedData['student_age'],
        'password' => Hash::make($validatedData['password'])
      ]);

    
    $name = $validatedData['student_name'];
    $email = $validatedData['student_email'];
    $age = $validatedData['student_age'];
    
    return "Hello $name <br> your email is: $email <br> your age: $age";

    }



}
