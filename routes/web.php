<?php 
 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\Auth\RegisteredUserController; 
use App\Http\Controllers\StudentController; 
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\HallController; 
use App\Http\Controllers\DayController;
use App\Http\Controllers\LecturerGroupController;
use App\Http\Controllers\StudentTimetableController;
Route::resource('timetables', StudentTimetableController::class);
Route::resource('lecturer_groups', LecturerGroupController::class);
Route::resource('days', DayController::class);
Route::resource('halls', HallController::class);
Route::resource('subjects', SubjectController::class);
Route::resource('students', StudentController::class);
// Show login page 
// Show login page first 
Route::get('/', function () { 
    return view('login'); 
}); 
 
// Handle login 
Route::post('/login', function (Request $request) { 
    $credentials = $request->validate([ 
        'email' => ['required', 'email'], 
        'password' => ['required'], 
    ]); 
 
    if (Auth::attempt($credentials)) { 
        $request->session()->regenerate(); 
        return redirect('/home'); // now /home exists 
    } 
    return back()->with('error', 'Invalid login')->withInput(); 
}); 
 
// Dashboard route  
Route::get('/home', function () { 
    return view('home'); 
})->name('home'); 
 
// Register routes 
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register'); 
Route::post('/register', [RegisteredUserController::class, 'store']); 
 
// Logout 
Route::post('/logout', function (Request $request) { 
    Auth::logout(); 
    $request->session()->invalidate(); 
    $request->session()->regenerateToken(); 
    return redirect('/'); 
})->name('logout');