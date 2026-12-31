<?php
namespace App\Http\Controllers;

class StudentController extends Controller
{
    public function index()
    {
        $name = 'Rahul';
        $course = 'BCA';
        return view('student', compact('name', 'course'));
    }
}
