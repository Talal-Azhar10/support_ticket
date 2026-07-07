@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Edit Staff</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('staff.update', $staff->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Staff Name</label>
            <input type="text"
                   name="staff_name"
                   class="form-control"
                   value="{{ old('staff_name', $staff->staff_name) }}"
                   required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email', $staff->email) }}"
                   required>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text"
                   name="phone"
                   class="form-control"
                   value="{{ old('phone', $staff->phone) }}"
                   required>
        </div>

        <div class="mb-3">
            <label>Department</label>

            <select name="department_id" class="form-select" required>

                @foreach($departments as $department)

                    <option value="{{ $department->id }}"
                        {{ $staff->department_id == $department->id ? 'selected' : '' }}>

                        {{ $department->department_name }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-3">
            <label>Designation</label>
            <input type="text"
                   name="designation"
                   class="form-control"
                   value="{{ old('designation', $staff->designation) }}"
                   required>
        </div>

        <button class="btn btn-primary">
            Update Staff
        </button>

        <a href="{{ route('staff.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection