<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student; 
class StudentLoginController extends Controller
{

   public function allStudents()
{
    $students = Student::all(); // fetch all students 
    return $students;
}
public function dashboard()
{
    $student = Auth::guard('student')->user(); // logged in student
    $tasks = $student->tasks; // student ke tasks
    $students = \App\Models\Student::all(); // all students list

    return view('students.dashboard', compact('student', 'tasks', 'students'));
}


    public function showLoginForm()
    {
        return view('auth.student-login');
    }

    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    if (Auth::guard('student')->attempt($credentials)) {
        $request->session()->regenerate();

        // ✅ AJAX response
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'redirect' => url('/student/dashboard')
            ]);
        }

        return redirect()->intended('/student/dashboard');
    }

    if ($request->ajax()) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid credentials'
        ], 401);
    }

    return back()->withErrors([
        'email' => 'Invalid credentials',
    ]);
}

    public function logout(Request $request)
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/student/login');
    }
}
