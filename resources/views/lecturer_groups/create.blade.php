@extends('layouts.template')

@section('page_title', 'Add New Lecturer Group')
@section('breadcrumb', 'Add Lecturer Group')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Create Lecturer Group Record</h3>
    </div>
        <form action="{{ route('lecturer_groups.store') }}" method="POST">
            @csrf
        <div class="card-body">
            <div class="form-group mb-3">
                <label for="name">Group Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="form-group mb-3">
                <label for="part">Part</label>
                <input type="text" class="form-control" id="part" name="part" required>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('lecturer_groups.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
        </form>
    </div>
@endsection