@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

    <h2>Students</h2>

    <a href="{{ route('students.create') }}" class="btn btn-primary">
        Add Student
    </a>

</div>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<table class="table table-bordered">

    <thead class="table-dark">

        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Class</th>
            <th>Section</th>
            <th>Roll No</th>
            <th width="180">Action</th>
        </tr>

    </thead>

    <tbody>

    @forelse($students as $student)

        <tr>

            <td>{{ $student->id }}</td>
            <td>{{ $student->student_name }}</td>
            <td>{{ $student->class }}</td>
            <td>{{ $student->section }}</td>
            <td>{{ $student->roll_no }}</td>

            <td>

                <a href="{{ route('students.edit',$student->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('students.destroy',$student->id) }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete Student?')">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="6" class="text-center">

                No Students Found

            </td>

        </tr>

    @endforelse

    </tbody>

</table>

@endsection