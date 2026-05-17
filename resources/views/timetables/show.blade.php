@extends('layouts.template')

@section('page_title', 'Timetable Details')
@section('breadcrumb', 'Timetable Details')

@section('content')
<div class="card mb-4">
     <div class="card-header">
        <h3 class="card-title">Student Timetable Details</h3>
    </div>       

        <div class="card-body p-0">
        <table class="table table-bordered table-striped mb-0 mt-4">
            <tr>
                <th width="30%">Student ID</th>
                <td>{{ $timetable->user_id }}</td>
            </tr>
            <tr>
                <th>Subject ID</th>
                <td>{{ $timetable->subject_id }}</td>
            </tr>
            <tr>
                <th>Day ID</th>
                <td>{{ $timetable->day_id }}</td>
            </tr>
            <tr>
                <th>Lecture Hall ID</th>
                <td>{{ $timetable->hall_id }}</td>
            </tr>
            <tr>
                <th>Lecturer Group ID</th>
                <td>{{ $timetable->lecturer_group_id }}</td>
            </tr>
            <tr>
                <th>Time From</th>
                <td>{{ $timetable->time_from }}</td>
            </tr>
            <tr>
                <th>Time To</th>
                <td>{{ $timetable->time_to }}</td>
            </tr>
        </table>
        </div>

        <div class="card-footer mt-3">
            <a href="{{ route('timetables.edit', $timetable->id) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('timetables.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
</div>
@endsection