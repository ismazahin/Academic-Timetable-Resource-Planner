<?php
namespace App\Http\Controllers;
use App\Models\Subject;
use Illuminate\Http\Request;
class SubjectController extends Controller
{


 // Display list of subjects
 public function index()
 {
 $subjects = Subject::all();
 return view('subjects.index', compact('subjects'));
 }
 // Show form to create a new subject
 public function create()
 {
 return view('subjects.create');
 }
 // Save new subject
 public function store(Request $request)
 {
 $request->validate([
 'subject_code' => 'required|unique:subjects',
 'subject_name' => 'required',
 ]);
 Subject::create($request->all());
 return redirect()->route('subjects.index')
 ->with('success', 'Subject created successfully.');
 }
 // Show a single subject
 public function show(Subject $subject)
 {
 return view('subjects.show', compact('subject'));
 }
 // Show edit form
 public function edit(Subject $subject)
 {
 return view('subjects.edit', compact('subject'));
 }
 // Update subject
 public function update(Request $request, Subject $subject)
 {
 $request->validate([
 'subject_code' =>
'required|unique:subjects,subject_code,' . $subject->id,
 'subject_name' => 'required',
 ]);
 $subject->update($request->all());
 return redirect()->route('subjects.index')
 ->with('success', 'Subject updated successfully.');
 }
 // Delete subject
 public function destroy(Subject $subject)
 {
 $subject->delete();
 return redirect()->route('subjects.index')
 ->with('success', 'Subject deleted successfully.');
 }
}