<?php

namespace App\Http\Controllers;

use App\Models\StudentTimetable;
use App\Models\User;
use App\Models\Subject;
use App\Models\Day;
use App\Models\Hall;
use App\Models\LecturerGroup;
use Illuminate\Http\Request;

class StudentTimetableController extends Controller
{
    public function index()
    {
        // We use 'with' to load the related data (Eager Loading)
        $timetables = StudentTimetable::all();
        return view('timetables.index', compact('timetables'));
    }

    public function create()
    {
        // Fetch all data for the dropdowns
        $users = User::all();
        $subjects = Subject::all();
        $days = Day::all();
        $halls = Hall::all();
        $groups = LecturerGroup::all();

        return view('timetables.create', compact('users', 'subjects', 'days', 'halls', 'groups'));
    }

   public function store(Request $request) 
{ 
$validated = $request->validate([ 
'user_id'            => 'required|exists:users,id', 
'subject_id'         => 'required|exists:subjects,id', 
'day_id'             => 'required|exists:days,id', 
'hall_id'            => 'required|exists:halls,id', 
'lecturer_group_id'  => 
'nullable|exists:lecturer_groups,id', 
'time_from'          => 'required|date_format:H:i', 
'time_to'            => 
'required|date_format:H:i|after:time_from', 
]); 
// Check hall conflict
 $conflict = StudentTimetable::where('hall_id', $request->hall_id) 
        ->where('day_id', $request->day_id) 
        ->where(function ($q) use ($request) { 
            $q->whereBetween('time_from', [$request->time_from, 
$request->time_to]) 
              ->orWhereBetween('time_to', [$request->time_from, 
$request->time_to]); 
        })->exists(); 
 
    if ($conflict) { 
        return back()->with('error', 'This hall is already 
booked at the selected time.') 
                     ->withInput(); 
    } 
 
    StudentTimetable::create($validated); 
    return redirect()->route('timetables.index')
>with('success', 'Timetable entry created.'); 
} 
public function edit(StudentTimetable $timetable)
{
    // Fetch related data for the dropdowns
    $users = User::all();
    $subjects = Subject::all();
    $days = Day::all();
    $halls = Hall::all();
    $groups = LecturerGroup::all();
    
    return view('timetables.edit', compact('timetable', 'users', 'subjects', 'days', 'halls', 'groups'));
}

public function update(Request $request, StudentTimetable $timetable)
{
    // Validation is recommended to ensure data integrity [cite: 2]
    $request->validate([
        'user_id' => 'required',
        'subject_id' => 'required',
        'day_id' => 'required',
        'hall_id' => 'required',
        'lecturer_group_id' => 'required',
        'time_from' => 'required',
        'time_to' => 'required',
    ]);

    $timetable->update($request->all());
    return redirect()->route('timetables.index')->with('success', 'Timetable entry updated successfully!');
}
public function show(StudentTimetable $timetable)
{
    return view('timetables.show', compact('timetable'));
}
/**
 * Remove the specified timetable entry from storage.
 */
public function destroy(StudentTimetable $timetable)
{
    // Delete the record from the database
    $timetable->delete();

    // Redirect back to the index page with a success message
    return redirect()->route('timetables.index')->with('success', 'Timetable entry deleted successfully!');
}
}