<?php

namespace App\Http\Controllers;

use App\Student;
use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function dashboard()
    {
        $student = session('student_user');
        $enrolledCourses = $student ? Student::find($student['id'])->enrolledCourses()->limit(5)->get() : collect();
        $recentCourses = Course::latest()->limit(6)->get();
        
        return view('student.dashboard', compact('student', 'enrolledCourses', 'recentCourses'));
    }

    public function profile()
    {
        $student = session('student_user');
        return view('student.profile', compact('student'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:1000',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'education_level' => 'nullable|string|max:100',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $student = Student::find(session('student_user')['id']);
        
        $data = $request->only([
            'name', 'phone', 'bio', 'date_of_birth', 'gender', 
            'address', 'city', 'country', 'education_level'
        ]);

        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('student-profiles', 'public');
            $data['profile_image'] = $imagePath;
        }

        $student->update($data);
        
        // Update session data
        session(['student_user' => $student->toArray()]);
        
        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function courses()
    {
        $student = Student::find(session('student_user')['id']);
        $enrolledCourses = $student->enrolledCourses()->with('instructor')->get();
        
        return view('student.courses', compact('enrolledCourses'));
    }

    public function enrollCourse(Request $request, Course $course)
    {
        $student = Student::find(session('student_user')['id']);
        
        if (!$student->enrolledCourses()->where('course_id', $course->id)->exists()) {
            $student->enrolledCourses()->attach($course->id, [
                'enrolled_at' => now(),
                'status' => 'active',
                'progress' => 0
            ]);
            
            return response()->json(['success' => true, 'message' => 'Successfully enrolled in course!']);
        }
        
        return response()->json(['success' => false, 'message' => 'Already enrolled in this course.']);
    }

    public function logout()
    {
        session()->forget('student_user');
        return redirect()->route('home')->with('success', 'Logged out successfully!');
    }

    public function register()
    {
        return view('student.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:students',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
        ]);

        $student = Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
        ]);

        return redirect()->route('student.login')->with('success', 'Registration successful! Please login.');
    }

    public function login()
    {
        return view('student.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $student = Student::where('email', $request->email)->first();

        if ($student && Hash::check($request->password, $student->password)) {
            if ($student->is_active) {
                session(['student_user' => $student->toArray()]);
                return redirect()->route('student.dashboard')->with('success', 'Welcome back!');
            } else {
                return back()->withErrors(['email' => 'Your account is inactive. Please contact support.']);
            }
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }
}
