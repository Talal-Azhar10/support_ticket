@extends('layouts.app')

@section('content')

<h2>Create Support Ticket</h2>

<form action="{{ route('tickets.store') }}" method="POST">

@csrf

<div class="mb-3">
    <label>Student</label>

    <select name="student_id" class="form-control">

        <option value="">Select Student</option>

        @foreach($students as $student)

            <option value="{{ $student->id }}">
                {{ $student->student_name }}
            </option>

        @endforeach

    </select>
</div>

<div class="mb-3">
    <label>Category</label>

    <select name="category_id" class="form-control">

        <option value="">Select Category</option>

        @foreach($categories as $category)

            <option value="{{ $category->id }}">
                {{ $category->category_name }}
            </option>

        @endforeach

    </select>
</div>

<div class="mb-3">
    <label>Subject</label>

    <input type="text"
           name="subject"
           class="form-control">
</div>

<div class="mb-3">

<label>Description</label>

<textarea name="description"
          rows="5"
          class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Priority</label>

<select name="priority"
        class="form-control">

<option value="Low">Low</option>
<option value="Medium">Medium</option>
<option value="High">High</option>

</select>

</div>

<button class="btn btn-success">

Submit Ticket

</button>

</form>

@endsection