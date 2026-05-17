@extends('layouts.template')

@section('page_title', 'Edit Subject')
@section('breadcrumb', 'Edit Subject')

@section('content')
   <div class="card mb-4">
        <div class="card-header">
        <h3 class="card-title">Edit Subject</h3>
    </div>
        
        <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
            @csrf
            @method('PUT')
             <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="form-group mb-3">
                <label for="code">Subject Code</label>
                <input type="text" class="form-control" id="code" name="code" value="{{ $subject->code }}" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="name">Subject Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $subject->name }}" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="description">Description</label>
                <input type="text" class="form-control" id="description" name="description" value="{{ $subject->description }}">
            </div>

            <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection