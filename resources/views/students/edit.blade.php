@extends('layouts.app')

@section('content')

<h2>Edit Student</h2>

<form action="{{ route('students.update',$student->id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">
<label>Student Name</label>
<input type="text"
       name="student_name"
       class="form-control"
       value="{{ $student->student_name }}">
</div>

<div class="mb-3">
<label>Class</label>
<input type="text"
       name="class"
       class="form-control"
       value="{{ $student->class }}">
</div>

<div class="mb-3">
<label>Section</label>
<input type="text"
       name="section"
       class="form-control"
       value="{{ $student->section }}">
</div>

<div class="mb-3">
<label>Parent Name</label>
<input type="text"
       name="parent_name"
       class="form-control"
       value="{{ $student->parent_name }}">
</div>

<div class="mb-3">
<label>Parent Email</label>
<input type="email"
       name="parent_email"
       class="form-control"
       value="{{ $student->parent_email }}">
</div>

<div class="mb-3">
<label>Parent Phone</label>
<input type="text"
       name="parent_phone"
       class="form-control"
       value="{{ $student->parent_phone }}">
</div>

<button class="btn btn-primary">
Update Student
</button>

<a href="{{ route('students.index') }}"
   class="btn btn-secondary">
Back
</a>

</form>

@endsection