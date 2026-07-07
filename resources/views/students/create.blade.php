@extends('layouts.app')

@section('content')

<h2>Add Student</h2>

<form action="{{ route('students.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Student Name</label>
<input type="text" name="student_name" class="form-control">
</div>

<div class="mb-3">
<label>Class</label>
<input type="text" name="class" class="form-control">
</div>

<div class="mb-3">
<label>Section</label>
<input type="text" name="section" class="form-control">
</div>

<div class="mb-3">
<label>Parent Name</label>
<input type="text" name="parent_name" class="form-control">
</div>

<div class="mb-3">
<label>Parent Email</label>
<input type="email" name="parent_email" class="form-control">
</div>

<div class="mb-3">
<label>Parent Phone</label>
<input type="text" name="parent_phone" class="form-control">
</div>

<button class="btn btn-success">
Save Student
</button>

</form>

@endsection