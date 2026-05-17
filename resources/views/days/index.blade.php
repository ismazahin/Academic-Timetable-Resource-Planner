@extends('layouts.template') 
 
@section('page_title', 'Days List') 
@section('breadcrumb', 'Days') 
 
@section('content') 
<div class="card">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

         <div class="card-header">
            <a href="{{ route('days.create') }}" class="btn btn-success">Add New Day</a>
        </div>
       <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Day Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($days as $day)
                        <tr>
                            <td>{{ $day->id }}</td>
                            <td>{{ $day->day_name }}</td>
                            <td>
                                <a href="{{ route('days.show', $day->id) }}" class="btn btn-info">View</a>
                                <a href="{{ route('days.edit', $day->id) }}" class="btn btn-primary">Edit</a>
                                <form action="{{ route('days.destroy', $day->id) }}" method="POST" style="display:inline;">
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