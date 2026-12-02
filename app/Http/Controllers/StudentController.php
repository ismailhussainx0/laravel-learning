<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
        'student_age' => 'required|numeric|min:18'
      ]);

    
    $name = $validatedData['student_name'];
    $email = $validatedData['student_email'];
    $age = $validatedData['student_age'];
    
    return "Hello $name <br> your email is: $email <br> your age: $age";

    }



}
