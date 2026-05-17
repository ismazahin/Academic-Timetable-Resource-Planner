@extends('layouts.template')

@section('page_title', 'Add New Student')
@section('breadcrumb', 'Add Student')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Create New Timetable</h3>
    </div>


        <form action="{{ route('timetables.store') }}" method="POST">
            @csrf
            <div class="card-body">
            <div class="form-group mb-3">
                <label>Student Name</label>
                <select name="user_id" class="form-control">
                    @foreach($users as $user) <option value="{{ $user->id }}">{{ $user->name }}</option> @endforeach
                </select>
            </div>
            <div class="form-group mb-3">
                <label>Subject</label>
                <select name="subject_id" class="form-control">
                    @foreach($subjects as $subject) <option value="{{ $subject->id }}">{{ $subject->name }}</option> @endforeach
                </select>
            </div>
            <div class="form-group mb-3">
                <label>Day</label>
                <select name="day_id" class="form-control">
                    @foreach($days as $day) <option value="{{ $day->id }}">{{ $day->day_name }}</option> @endforeach
                </select>
            </div>
            <div class="form-group mb-3">
                <label>Hall</label>
                <select name="hall_id" class="form-control">
                    @foreach($halls as $hall) <option value="{{ $hall->id }}">{{ $hall->lecture_hall_name }}</option> @endforeach
                </select>
            </div>
            <div class="form-group mb-3">
                <label>Lecturer Group</label>
                <select name="lecturer_group_id" class="form-control">
                    @foreach($groups as $group) <option value="{{ $group->id }}">{{ $group->name }}</option> @endforeach
                </select>
            </div>
            <div class="form-group mb-3">
                <label>Time From</label>
                <input type="time" name="time_from" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label>Time To</label>
                <input type="time" name="time_to" class="form-control">
            </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-success">Save</button>
                <a href="{{ route('timetables.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
</div>
@endsection