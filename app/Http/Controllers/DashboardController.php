<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Check if user is logged in
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Total students
        $totalStudents = Student::count();
        
        // Active students (if you have is_active column)
        $activeStudents = Student::where('is_active', true)->count();
        
        // Gender statistics
        $maleStudents = Student::where('gender', 'male')->count();
        $femaleStudents = Student::where('gender', 'female')->count();
        $otherStudents = Student::where('gender', 'other')->count();
        
        // Students created this month
        $studentsThisMonth = Student::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        
        // Students created last 7 days
        $studentsLast7Days = Student::where('created_at', '>=', Carbon::now()->subDays(7))
            ->count();
        
        // Recent students (last 5)
        $recentStudents = Student::latest()->take(5)->get();
        
        // Monthly statistics for chart (last 6 months)
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $count = Student::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            
            $monthlyStats[] = [
                'month' => $month->format('M Y'),
                'count' => $count
            ];
        }
        
        // Gender percentage
        $genderPercentage = [
            'male' => $totalStudents > 0 ? round(($maleStudents / $totalStudents) * 100, 1) : 0,
            'female' => $totalStudents > 0 ? round(($femaleStudents / $totalStudents) * 100, 1) : 0,
            'other' => $totalStudents > 0 ? round(($otherStudents / $totalStudents) * 100, 1) : 0,
        ];
        
        return view('dashboard', compact(
            'totalStudents',
            'activeStudents',
            'maleStudents',
            'femaleStudents',
            'otherStudents',
            'studentsThisMonth',
            'studentsLast7Days',
            'recentStudents',
            'monthlyStats',
            'genderPercentage'
        ));
    }
}