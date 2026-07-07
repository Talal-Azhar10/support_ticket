@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Add Staff Member</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('staff.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label">Staff Name</label>
            <input type="text"
                   name="staff_name"
                   class="form-control"
                   value="{{ old('staff_name') }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email') }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text"
                   name="phone"
                   class="form-control"
                   value="{{ old('phone') }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Department</label>

            <select name="department_id" class="form-select" required>

                <option value="">Select Department</option>

                @foreach($departments as $department)

                    <option value="{{ $department->id }}"
                        {{ old('department_id') == $department->id ? 'selected' : '' }}>

                        {{ $department->department_name }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-3">
            <label class="form-label">Designation</label>
            <input type="text"
                   name="designation"
                   class="form-control"
                   value="{{ old('designation') }}"
                   required>
        </div>

        <button type="submit" class="btn btn-success">
            Save Staff
        </button>

        <a href="{{ route('staff.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection