@extends('layouts.template')

@section('page_title', 'Lecture Halls Details')
@section('breadcrumb', 'Lecture Halls Details')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Lecture Hall Details</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <tr><th>Hall Name</th><td>{{ $hall->lecture_hall_name }}</td></tr>
            <tr><th>Location / Place</th><td>{{ $hall->lecture_hall_place }}</td></tr>
        </table>
    </div>
     <div class="card-footer">
        <a href="{{ route('halls.edit', $hall->id) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('halls.index') }}" class="btn btn-secondary">Back to List</a>
     </div>
</div>
</div>
@endsection