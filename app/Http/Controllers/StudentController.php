<?php 
 
namespace App\Http\Controllers; 
 
use App\Models\User; 
use Illuminate\Http\Request; 
 
class StudentController extends Controller 
{ 
    // Display a list of all students (users) 
    public function index() 
    { 
        $students = User::all();  // Retrieve all students from the users table 
        return view('students.index', compact('students'));  // Pass students to the view 
    } 
 
    // Show form to create a new student 
    public function create() 
    { 
        return view('students.create');  // Return the form to create a student 
    } 
 
    // Store a newly created student in the database 
    public function store(Request $request) 
    { 
        // Validate incoming data 
        $request->validate([ 
            'name' => 'required', 
            'email' => 'required|email|unique:users,email', 
            'phone_number' => 'nullable', 
            'address' => 'nullable', 
            'password' => 'required|confirmed', 
        ]); 
 
        // Create a new student (user) and store it in the database 
        User::create([ 
            'name' => $request->name, 
            'email' => $request->email, 
            'phone_number' => $request->phone_number, 
            'address' => $request->address, 
            'password' => bcrypt($request->password), 
        ]); 
 
        return redirect()->route('students.index')->with('success', 'Student created successfully!'); 
    } 
 
    // Show details of a single student 
    public function show(User $student) 
    { 
        return view('students.show', compact('student'));  // Return the show view 
    } 
 
    // Show form to edit a student's data 
    public function edit(User $student) 
    { 
        return view('students.edit', compact('student'));  // Return the edit view with student data 
    } 
 
    // Update a student's details in the database 
    public function update(Request $request, User $student) 
    { 
        $request->validate([ 
            'name' => 'required', 
            'email' => 'required|email|unique:users,email,' . 
$student->id, 
            'phone_number' => 'nullable', 
            'address' => 'nullable', 
        ]); 
 
        $student->update($request->all());  // Update the student's data 
 
        return redirect()->route('students.index')->with('success', 'Student updated successfully!'); 
    } 
 
    // Delete a student from the database 
    public function destroy(User $student) 
    { 
        $student->delete();  // Delete the student record 
 
        return redirect()->route('students.index')->with('success', 'Student deleted successfully!'); 
    } 
} 