@extends('layouts.template')

@section('page_title', 'Edit Days')
@section('breadcrumb', 'Edit Days')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Edit Day Details</h3>
    </div>
        <form action="{{ route('days.update', $day->id) }}" method="POST">
            @csrf 
            @method('PUT')
        <div class="card-body">

            <div class="form-group mb-3">
                <label for="day_name">Day Name</label>
                <input type="text" class="form-control" id="day_name" name="day_name" value="{{ $day->day_name }}" required>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('days.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
        </form>
</div>
@endsection