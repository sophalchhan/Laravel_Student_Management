<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Constructor - Set middleware permissions
     */
    public function __construct()
    {
        // Only admin can delete students
        // $this->middleware('role:admin')->only(['destroy']);
        
        // Admin can do everything, user can only view and edit
        // User cannot create, store, or delete
        // $this->middleware('role:admin')->except(['index', 'show', 'edit', 'update']);
    }

    /**
     * Display a listing of the students.
     * Both Admin and User can access
     */
    public function index()
    {
        $students = Student::latest()->paginate(10);
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new student.
     * Only Admin can access
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created student in storage.
     * Only Admin can access
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:male,female,other',
        ]);

        $student = Student::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Student created successfully!',
                'student' => $student
            ]);
        }

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully!');
    }

    /**
     * Display the specified student.
     * Both Admin and User can access
     */
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified student.
     * Both Admin and User can access
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified student in storage.
     * Both Admin and User can access
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:male,female,other',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified student from storage.
     * Only Admin can access
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}