@extends('layouts.app')

@section('content')

<h2>Edit Department</h2>

<form action="{{ route('departments.update',$department->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label class="form-label">Department Name</label>

        <input
            type="text"
            name="department_name"
            class="form-control"
            value="{{ old('department_name', $department->department_name) }}"
        >

        @error('department_name')
            <div class="text-danger">{{ $message }}</div>
        @enderror

    </div>

    <button class="btn btn-primary">Update</button>

    <a href="{{ route('departments.index') }}" class="btn btn-secondary">
        Back
    </a>

</form>

@endsection