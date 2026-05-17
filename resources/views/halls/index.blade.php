@extends('layouts.template') 
 
@section('page_title', 'Lecture Halls List') 
@section('breadcrumb', 'Lecture Halls') 
 
@section('content') 
    <div class="card">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="card-header">
        <a href="{{ route('halls.create') }}" class="btn btn-success ">Add New Lecture Hall</a>
        </div>
        <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Hall Name</th>
                    <th>Location / Place</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($halls as $hall)
                    <tr>
                        <td>{{ $hall->id }}</td>
                        <td>{{ $hall->lecture_hall_name }}</td>
                        <td>{{ $hall->lecture_hall_place }}</td>
                        <td>
                            <a href="{{ route('halls.show', $hall->id) }}" class="btn btn-info">View</a>
                            <a href="{{ route('halls.edit', $hall->id) }}" class="btn btn-primary">Edit</a>
                            <form action="{{ route('halls.destroy', $hall->id) }}" method="POST" style="display:inline;">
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