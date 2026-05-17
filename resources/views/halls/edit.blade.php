@extends('layouts.template')

@section('page_title', 'Edit Lecture Halls')
@section('breadcrumb', 'Edit Lecture Halls')

@section('content')
<div class="card mb-4">
  <div class="card-header">
        <h3 class="card-title">Edit Lecture Hall</h3>
    </div>
        <form action="{{ route('halls.update', $hall->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="form-group mb-3">
                    <label for="lecture_hall_name">Lecture Hall Name</label>
                    <input type="text" class="form-control" id="lecture_hall_name" name="lecture_hall_name" value="{{ $hall->lecture_hall_name }}" required>
                </div>
                <div class="form-group mb-3">
                    <label for="lecture_hall_place">Location / Place</label>
                    <input type="text" class="form-control" id="lecture_hall_place" name="lecture_hall_place" value="{{ $hall->lecture_hall_place }}" required>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('halls.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection