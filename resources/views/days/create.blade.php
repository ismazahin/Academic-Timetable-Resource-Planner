@extends('layouts.template')

@section('page_title', 'Add New Student')
@section('breadcrumb', 'Add Student')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Create New Day</h3>
    </div>
        <form action="{{ route('days.store') }}" method="POST">
            @csrf
            <div class="card-body">
            <div class="form-group mb-3">
                <label for="day_name">Day Name</label>
                <input type="text" class="form-control" id="day_name" name="day_name" required>
            </div>
            </div>
             <div class="card-footer">
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('days.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
        </form>
</div>
@endsection