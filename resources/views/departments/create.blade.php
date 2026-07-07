@extends('layouts.app')

@section('content')

<h2>Add Department</h2>

<form action="{{ route('departments.store') }}" method="POST">

    @csrf

    <div class="mb-3">

        <label class="form-label">Department Name</label>

        <input
            type="text"
            name="department_name"
            class="form-control"
            value="{{ old('department_name') }}"
        >

        @error('department_name')
            <div class="text-danger">
                {{ $message }}
            </div>
        @enderror

    </div>

    <button type="submit" class="btn btn-success">
        Save Department
    </button>

    <a href="{{ route('departments.index') }}" class="btn btn-secondary">
        Back
    </a>

</form>

@endsection