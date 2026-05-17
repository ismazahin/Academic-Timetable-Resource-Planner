@extends('layouts.template')

@section('page_title', 'Lecturer Group Details')
@section('breadcrumb', 'Lecturer Group Details')

@section('content')
    <div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Group Details</h3>
        </div>
        <table class="table">
            <tr><th>Name</th><td>{{ $lecturer_group->name }}</td></tr>
            <tr><th>Part</th><td>{{ $lecturer_group->part }}</td></tr>
        </table>
        <div class="card-footer">
        <a href="{{ route('lecturer_groups.edit', $lecturer_group->id) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('lecturer_groups.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
@endsection