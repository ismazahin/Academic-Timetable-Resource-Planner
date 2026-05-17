@extends('layouts.template')

@section('page_title', 'Add New Student')
@section('breadcrumb', 'Add Student')

@section('content')
   <div class="container-fluid"> 
    <div class="card"> 
        <div class="card-header"> 
            <h3>Add New Subject</h3> 
        </div> 
        <div class="card-body"> 
            {{-- Show all errors at the top --}} 
            @if($errors->any()) 
                <div class="alert alert-danger"> 
                    <ul class="mb-0"> 
                        @foreach($errors->all() as $error) 
                            <li>{{ $error }}</li> 
                        @endforeach 
                    </ul> 
                </div> 
            @endif 
 
            <form action="{{ route('subjects.store') }}" 
method="POST"> 
                @csrf 
 
                <div class="form-group"> 
                    <label>Subject Code *</label> 
                    <input type="text" name="subject_code" 
                           class="form-control @error('subject_code') 
is-invalid @enderror" 
                           value="{{ old('subject_code') }}" 
required> 
                    @error('subject_code') 
                        <div class="invalid-feedback">{{ $message 
}}</div> 
                    @enderror 
                </div> 
 
                <div class="form-group"> 
                    <label>Subject Name *</label> 
                    <input type="text" name="subject_name" 
                           class="form-control @error('subject_name') 
is-invalid @enderror" 
                           value="{{ old('subject_name') }}" 
required> 
                    @error('subject_name') 
                        <div class="invalid-feedback">{{ $message 
}}</div> 
                    @enderror 
                </div> 
 
                <div class="form-group"> 
                    <label>Lecturer Name</label> 
                    <input type="text" name="lecturer_name" 
class="form-control @error('lecture_name') is-invalid @enderror"  
                           value="{{ old('lecture_name') }}" 
required> 
                    @error('lecture_name') 
                        <div class="invalid-feedback">{{ $message 
}}</div> 
                    @enderror 
                </div> 
 
                <button type="submit" class="btn btn
success">Save</button> 
                <a href="{{ route('subjects.index') }}" class="btn 
btn-secondary">Cancel</a> 
            </form> 
        </div> 
    </div> 
</div> 
@endsection 