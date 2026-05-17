@extends('layouts.template')

@section('page_title', 'Subject Details')
@section('breadcrumb', 'Subject Details')

@section('content')
<div class="card mb-4">
     <div class="card-header">
        <h3 class="card-title">View Subject Details</h3>
    </div>
        <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <tr><th>Subject Code</th><td>{{ $subject->code }}</td></tr>
            <tr><th>Subject Name</th><td>{{ $subject->name }}</td></tr>
            <tr><th>Description</th><td>{{ $subject->description }}</td></tr>
        </table>
       </div> 
       <div class="card-footer">
        <a href="{{ route('subjects.edit', $subject->id) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
@endsection