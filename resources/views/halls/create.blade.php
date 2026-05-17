@extends('layouts.template')

@section('page_title', 'Add New Student')
@section('breadcrumb', 'Add Student')

@section('content')
<div class="card mb-4">
 <div class="card-header">
        <h3 class="card-title">Create New Lecture Hall</h3>
    </div>

     <form action="{{ route('halls.store') }}" method="POST">
        @csrf
            <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

       
           
            <div class="form-group mb-3">
                <label for="lecture_hall_name">Lecture Hall Name</label>
                <input type="text" class="form-control" id="lecture_hall_name" name="lecture_hall_name" required>
            </div>
            <div class="form-group mb-3">
                <label for="lecture_hall_place">Location / Place</label>
                <input type="text" class="form-control" id="lecture_hall_place" name="lecture_hall_place" required>
            </div>
        </div>
             <div class="card-footer">
                <button type="submit" class="btn btn-success">Save</button>
                <a href="{{ route('halls.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
    </form>
    </div>
</div>
@endsection