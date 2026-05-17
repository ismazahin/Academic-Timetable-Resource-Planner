@extends('layouts.template')

@section('page_title', 'Edit Lecturer Group')
@section('breadcrumb', 'Edit Lecturer Group')

@section('content')
    <div class="container mt-4">
        <h2>Edit Group</h2>
        <form action="{{ route('lecturer_groups.update', $lecturer_group->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label for="name">Group Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $lecturer_group->name }}" required>
            </div>
            <div class="form-group">
                <label for="part">Part</label>
                <input type="text" class="form-control" id="part" name="part" value="{{ $lecturer_group->part }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
@endsection