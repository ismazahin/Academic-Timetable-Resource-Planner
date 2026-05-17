@extends('layouts.template')

@section('page_title', 'Days Details')
@section('breadcrumb', 'Days Details')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Days Details</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <tr><th>Day Name</th><td>{{ $day->day_name }}</td></tr>
        </table>
    </div>
    <div class="card-footer">
        <a href="{{ route('days.edit', $day->id) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('days.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
</div>
@endsection