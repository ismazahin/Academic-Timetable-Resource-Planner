@extends('layouts.template') 
 
@section('page_title', 'Timetable List') 
@section('breadcrumb', 'Timetable') 
 
@section('content') 
<div class="card">  
        @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        <div class="card-header">
        <a href="{{ route('timetables.create') }}" class="btn btn-success">Add New Timetable</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Subject ID</th>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($timetables as $timetable)
                    <tr>
                        <td>{{ $timetable->user_id }}</td>
                        <td>{{ $timetable->subject_id }}</td>
                        <td>{{ $timetable->day_id }}</td>
                        <td>{{ $timetable->time_from }} - {{ $timetable->time_to }}</td>
                        <td>
                            <a href="{{ route('timetables.show', $timetable->id) }}" class="btn btn-info">View</a>
                            <a href="{{ route('timetables.edit', $timetable->id) }}" class="btn btn-primary">Edit</a>
                            <form action="{{ route('timetables.destroy', $timetable->id) }}" method="POST" style="display:inline;">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
</div>
@endsection