<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Attendance;
use App\Models\Notification;

class PageController extends Controller
{
    public function splash()
    {
        return view('splash');
    }

    public function login()
    {
        return view('login');
    }

    public function signup()
    {
        return view('signup');
    }

    public function dashboard()
    {
        $totalStudents = Student::count();
        $totalTeachers = Teacher::count();
        $totalCourses = Course::count();
        $avgAttendance = 89; // Placeholder
        
        // Get recent activities (latest updates/creations)
        $recentActivities = [];
        
        // Latest students added
        $latestStudents = Student::latest()->take(2)->get();
        foreach ($latestStudents as $student) {
            $recentActivities[] = [
                'type' => 'student_added',
                'message' => 'New student added: ' . $student->first_name . ' ' . $student->last_name,
                'icon' => 'fa-user-plus',
                'color' => 'text-primary',
                'timestamp' => $student->created_at ?? now()
            ];
        }
        
        // Latest attendance records
        $latestAttendances = Attendance::with('student')->latest()->take(3)->get();
        foreach ($latestAttendances as $attendance) {
            $status = $attendance->status === 'present' ? 'marked Present' : 'marked Absent';
            $recentActivities[] = [
                'type' => 'attendance_marked',
                'message' => $attendance->student->first_name . ' ' . $attendance->student->last_name . ' ' . $status,
                'icon' => 'fa-calendar-check',
                'color' => $attendance->status === 'present' ? 'text-success' : 'text-danger',
                'timestamp' => $attendance->created_at ?? now()
            ];
        }
        
        // Sort activities by timestamp (newest first) and take top 5
        usort($recentActivities, function($a, $b) {
            return $b['timestamp']->timestamp <=> $a['timestamp']->timestamp;
        });
        $recentActivities = array_slice($recentActivities, 0, 5);
        
        $notifications = Notification::latest()->take(5)->get();

        return view('dashboard', compact('totalStudents', 'totalTeachers', 'totalCourses', 'avgAttendance', 'recentActivities', 'notifications'));
    }
}
