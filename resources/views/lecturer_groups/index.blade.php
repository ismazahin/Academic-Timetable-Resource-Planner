 @extends('layouts.template') 
 
@section('page_title', 'Lecturer Group List') 
@section('breadcrumb', 'Lecturer Group') 
 
@section('content') 
     @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
   <div class="card">
        <div class="card-header">
        <a href="{{ route('lecturer_groups.create') }}" class="btn btn-success mb-3">Add New Group</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Part</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($groups as $group)
                    <tr>
                        <td>{{ $group->id }}</td>
                        <td>{{ $group->name }}</td>
                        <td>{{ $group->part }}</td>
                        <td>
                            <a href="{{ route('lecturer_groups.show', $group->id) }}" class="btn btn-info">View</a>
                            <a href="{{ route('lecturer_groups.edit', $group->id) }}" class="btn btn-primary">Edit</a>
                            <form action="{{ route('lecturer_groups.destroy', $group->id) }}" method="POST" style="display:inline;">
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
@endsection