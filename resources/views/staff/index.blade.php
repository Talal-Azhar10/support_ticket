@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Staff Management</h2>

        <a href="{{ route('staff.create') }}" class="btn btn-primary">
            Add Staff
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Designation</th>
                <th width="180">Actions</th>
            </tr>
        </thead>

        <tbody>

        @forelse($staff as $member)

            <tr>

                <td>{{ $member->id }}</td>

                <td>{{ $member->staff_name }}</td>

                <td>{{ $member->email }}</td>

                <td>{{ $member->phone }}</td>

                <td>{{ $member->department->department_name ?? '-' }}</td>

                <td>{{ $member->designation }}</td>

                <td>

                    <a href="{{ route('staff.edit', $member->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('staff.destroy', $member->id) }}"
                          method="POST"
                          style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this staff member?')">

                            Delete

                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="7" class="text-center">

                    No Staff Found

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection