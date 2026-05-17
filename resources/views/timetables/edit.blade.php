@extends('layouts.template')

@section('page_title', 'Edit Student')
@section('breadcrumb', 'Edit Student')

@section('content')
<div class="card mb-4">
      <div class="card-header">
        <h3 class="card-title">Edit Student Timetable</h3>
    </div>      

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('timetables.update', $timetable->id) }}" method="POST">
            @csrf
            @method('PUT')
    <div class="card-body">
            <div class="form-group mb-3">
                <label for="user_id">Student Name</label>
                <select name="user_id" id="user_id" class="form-control" required>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ $timetable->user_id == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="subject_id">Subject</label>
                <select name="subject_id" id="subject_id" class="form-control" required>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ $timetable->subject_id == $subject->id ? 'selected' : '' }}>
                            {{ $subject->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="day_id">Day</label>
                <select name="day_id" id="day_id" class="form-control" required>
                    @foreach($days as $day)
                        <option value="{{ $day->id }}" {{ $timetable->day_id == $day->id ? 'selected' : '' }}>
                            {{ $day->day_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="hall_id">Lecture Hall</label>
                <select name="hall_id" id="hall_id" class="form-control" required>
                    @foreach($halls as $hall)
                        <option value="{{ $hall->id }}" {{ $timetable->hall_id == $hall->id ? 'selected' : '' }}>
                            {{ $hall->lecture_hall_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="lecturer_group_id">Lecturer Group</label>
                <select name="lecturer_group_id" id="lecturer_group_id" class="form-control" required>
                    @foreach($groups as $group)
                        <option value="{{ $group->id }}" {{ $timetable->lecturer_group_id == $group->id ? 'selected' : '' }}>
                            {{ $group->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="time_from">Time From</label>
                <input type="time" class="form-control" id="time_from" name="time_from" value="{{ $timetable->time_from }}" required>
            </div>

            <div class="form-group mb-3">
                <label for="time_to">Time To</label>
                <input type="time" class="form-control" id="time_to" name="time_to" value="{{ $timetable->time_to }}" required>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('timetables.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
        </form>
</div>
@endsection