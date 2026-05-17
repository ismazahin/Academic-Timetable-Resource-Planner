@extends('layouts.template')

@section('page_title', 'Student Details')
@section('breadcrumb', 'Student Details')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">View Student Record</h3>
    </div>
    
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <tbody>
                <tr>
                    <th style="width: 200px;">Student ID</th>
                    <td>{{ $student->id }}</td>
                </tr>
                <tr>
                    <th>Name</th>
                    <td>{{ $student->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $student->email }}</td>
                </tr>
                <tr>
                    <th>Phone Number</th>
                    <td>{{ $student->phone_number }}</td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td>{{ $student->address }}</td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <div class="card-footer">
        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
</div>
@endsection