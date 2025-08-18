<?php

namespace App\Http\Controllers;

use App\Mentor;
use App\Course;
use App\CourseLesson;
use App\MentorEarning;
use App\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class MentorController extends Controller
{
    public function dashboard()
    {
        $mentor = session('mentor_user');
        
        // Refresh mentor data from database
        $mentorObj = Mentor::find($mentor->id);
        session(['mentor_user' => $mentorObj]);
        
        $courses = $mentorObj->courses()->latest()->limit(5)->get();
        $totalStudents = $mentorObj->courses()->withCount('students')->get()->sum('students_count') ?? 0;
        $totalCourses = $mentorObj->courses()->count() ?? 0;
        $recentEnrollments = $mentorObj->courses()
            ->join('course_student_enrollments', 'courses.id', '=', 'course_student_enrollments.course_id')
            ->join('students', 'course_student_enrollments.student_id', '=', 'students.id')
            ->select('students.name', 'courses.title', 'course_student_enrollments.enrolled_at')
            ->latest('course_student_enrollments.enrolled_at')
            ->limit(10)
            ->get();
        
        return view('mentor.dashboard', compact('mentor', 'courses', 'totalStudents', 'totalCourses', 'recentEnrollments'));
    }

    public function courses()
    {
        $mentor = session('mentor_user');
        $mentorObj = Mentor::find($mentor->id);
        $courses = $mentorObj->courses()->with(['students', 'category'])->paginate(10);
        
        return view('mentor.courses.index', compact('courses'));
    }

    public function createCourse()
    {
        $categories = \App\Category::all();
        return view('mentor.courses.create', compact('categories'));
    }

    public function storeCourse(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'required|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|string|max:100',
            'level' => 'required|in:beginner,intermediate,advanced',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video_url' => 'nullable|url',
            'requirements' => 'nullable|string',
            'learning_outcomes' => 'nullable|string'
        ]);

        $data = $request->all();
        $data['mentor_id'] = session('mentor_user')->id;
        $data['slug'] = \Str::slug($request->title) . '-' . time();
        $data['status'] = 'active';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('course-images', 'public');
        }

        Course::create($data);
        
        return redirect()->route('mentor.courses')->with('success', 'Course created successfully!');
    }

    public function editCourse(Course $course)
    {
        if ($course->mentor_id !== session('mentor_user')->id) {
            abort(403, 'Unauthorized');
        }
        
        $categories = \App\Category::all();
        return view('mentor.courses.edit', compact('course', 'categories'));
    }

    public function updateCourse(Request $request, Course $course)
    {
        if ($course->mentor_id !== session('mentor_user')->id) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'required|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|string|max:100',
            'level' => 'required|in:beginner,intermediate,advanced',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video_url' => 'nullable|url',
            'requirements' => 'nullable|string',
            'learning_outcomes' => 'nullable|string'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('course-images', 'public');
        }

        $course->update($data);
        
        return redirect()->route('mentor.courses')->with('success', 'Course updated successfully!');
    }

    public function deleteCourse(Course $course)
    {
        if ($course->mentor_id !== session('mentor_user')->id) {
            abort(403, 'Unauthorized');
        }
        
        $course->delete();
        return redirect()->route('mentor.courses')->with('success', 'Course deleted successfully!');
    }

    public function courseStudents(Course $course)
    {
        if ($course->mentor_id !== session('mentor_user')->id) {
            abort(403, 'Unauthorized');
        }
        
        $students = $course->students()->withPivot('enrolled_at', 'progress', 'status')->get();
        
        return view('mentor.courses.students', compact('course', 'students'));
    }

    public function profile()
    {
        $mentor = session('mentor_user');
        return view('mentor.profile', compact('mentor'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string',
            'expertise' => 'nullable|string',
            'experience_years' => 'nullable|integer|min:0',
            'hourly_rate' => 'nullable|numeric|min:0',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $mentor = Mentor::find(session('mentor_user')->id);
        
        $data = $request->only([
            'name', 'phone', 'bio', 'expertise', 'experience_years', 'hourly_rate'
        ]);

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('mentor-profiles', 'public');
        }

        $mentor->update($data);
        
        session(['mentor_user' => $mentor]);
        
        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Show lessons for a specific course
     */
    public function courseLessons(Course $course)
    {
        if ($course->mentor_id !== session('mentor_user')->id) {
            abort(403, 'Unauthorized');
        }
        
        $lessons = CourseLesson::where('course_id', $course->id)
                              ->ordered()
                              ->paginate(20);
        
        return view('mentor.courses.lessons.index', compact('course', 'lessons'));
    }

    /**
     * Show create lesson form
     */
    public function createLesson(Course $course)
    {
        if ($course->mentor_id !== session('mentor_user')->id) {
            abort(403, 'Unauthorized');
        }
        
        return view('mentor.courses.lessons.create', compact('course'));
    }

    /**
     * Store new lesson
     */
    public function storeLesson(Request $request, Course $course)
    {
        if ($course->mentor_id !== session('mentor_user')->id) {
            abort(403, 'Unauthorized');
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'video_url' => 'nullable|url',
            'video_duration' => 'nullable|string|max:10',
            'lesson_type' => 'required|in:video,text,quiz,assignment',
            'sort_order' => 'nullable|integer|min:0',
            'is_preview' => 'boolean',
            'is_published' => 'boolean',
            'resources' => 'nullable|array',
            'resources.*.name' => 'required_with:resources|string|max:255',
            'resources.*.url' => 'required_with:resources|url',
            'resources.*.type' => 'required_with:resources|string|max:50'
        ]);

        $data = $request->all();
        $data['course_id'] = $course->id;
        $data['slug'] = \Str::slug($request->title) . '-' . time();
        
        if (!$data['sort_order']) {
            $maxOrder = CourseLesson::where('course_id', $course->id)->max('sort_order');
            $data['sort_order'] = $maxOrder + 1;
        }

        CourseLesson::create($data);

        return redirect()->route('mentor.courses.lessons', $course)
                         ->with('success', 'Lesson created successfully!');
    }

    /**
     * Show edit lesson form
     */
    public function editLesson(Course $course, CourseLesson $lesson)
    {
        if ($course->mentor_id !== session('mentor_user')->id || $lesson->course_id !== $course->id) {
            abort(403, 'Unauthorized');
        }
        
        return view('mentor.courses.lessons.edit', compact('course', 'lesson'));
    }

    /**
     * Update lesson
     */
    public function updateLesson(Request $request, Course $course, CourseLesson $lesson)
    {
        if ($course->mentor_id !== session('mentor_user')->id || $lesson->course_id !== $course->id) {
            abort(403, 'Unauthorized');
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'video_url' => 'nullable|url',
            'video_duration' => 'nullable|string|max:10',
            'lesson_type' => 'required|in:video,text,quiz,assignment',
            'sort_order' => 'nullable|integer|min:0',
            'is_preview' => 'boolean',
            'is_published' => 'boolean',
            'resources' => 'nullable|array',
            'resources.*.name' => 'required_with:resources|string|max:255',
            'resources.*.url' => 'required_with:resources|url',
            'resources.*.type' => 'required_with:resources|string|max:50'
        ]);

        $lesson->update($request->all());

        return redirect()->route('mentor.courses.lessons', $course)
                         ->with('success', 'Lesson updated successfully!');
    }

    /**
     * Delete lesson
     */
    public function deleteLesson(Course $course, CourseLesson $lesson)
    {
        if ($course->mentor_id !== session('mentor_user')->id || $lesson->course_id !== $course->id) {
            abort(403, 'Unauthorized');
        }
        
        $lesson->delete();

        return redirect()->route('mentor.courses.lessons', $course)
                         ->with('success', 'Lesson deleted successfully!');
    }

    /**
     * Show earnings page
     */
    public function earnings()
    {
        $mentor = session('mentor_user');
        
        $earnings = MentorEarning::where('mentor_id', $mentor->id)
                                ->with(['course', 'student'])
                                ->orderBy('earned_at', 'desc')
                                ->paginate(20);
        
        $totalEarnings = MentorEarning::where('mentor_id', $mentor->id)
                                     ->completed()
                                     ->sum('net_amount');
        
        $pendingEarnings = MentorEarning::where('mentor_id', $mentor->id)
                                       ->pending()
                                       ->sum('net_amount');
        
        $withdrawnEarnings = MentorEarning::where('mentor_id', $mentor->id)
                                          ->where('status', 'withdrawn')
                                          ->sum('net_amount');
        
        $monthlySales = MentorEarning::where('mentor_id', $mentor->id)
                                    ->completed()
                                    ->whereMonth('earned_at', now()->month)
                                    ->sum('net_amount');
        
        $stats = [
            'total_earnings' => $totalEarnings,
            'pending_earnings' => $pendingEarnings,
            'withdrawn_earnings' => $withdrawnEarnings,
            'available_balance' => $totalEarnings - $withdrawnEarnings,
            'monthly_sales' => $monthlySales
        ];
        
        return view('mentor.earnings', compact('earnings', 'stats'));
    }

    /**
     * Show students overview
     */
    public function students()
    {
        $mentor = session('mentor_user');
        $mentorObj = Mentor::find($mentor->id);
        
        // Get all courses with their students
        $courses = $mentorObj->courses()
                            ->with(['students' => function($query) {
                                $query->withPivot('enrolled_at', 'progress', 'status');
                            }])
                            ->get();
        
        $totalStudents = $mentorObj->courses()
                                  ->join('course_student_enrollments', 'courses.id', '=', 'course_student_enrollments.course_id')
                                  ->distinct('course_student_enrollments.student_id')
                                  ->count('course_student_enrollments.student_id');
        
        $activeStudents = $mentorObj->courses()
                                   ->join('course_student_enrollments', 'courses.id', '=', 'course_student_enrollments.course_id')
                                   ->where('course_student_enrollments.status', 'active')
                                   ->distinct('course_student_enrollments.student_id')
                                   ->count('course_student_enrollments.student_id');
        
        $completedStudents = $mentorObj->courses()
                                      ->join('course_student_enrollments', 'courses.id', '=', 'course_student_enrollments.course_id')
                                      ->where('course_student_enrollments.status', 'completed')
                                      ->count('course_student_enrollments.student_id');
        
        $stats = [
            'total_students' => $totalStudents,
            'active_students' => $activeStudents,
            'completed_students' => $completedStudents,
            'completion_rate' => $totalStudents > 0 ? round(($completedStudents / $totalStudents) * 100, 1) : 0
        ];
        
        return view('mentor.students', compact('courses', 'stats'));
    }

    public function logout()
    {
        session()->forget('mentor_user');
        return redirect()->route('home')->with('success', 'Logged out successfully!');
    }
}
