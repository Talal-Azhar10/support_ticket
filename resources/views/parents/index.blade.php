@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h2>Parents</h2>

        <a href="{{ route('parents.create') }}" class="btn btn-primary">
            Add Parent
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
                <th>Parent Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th width="180">Actions</th>
            </tr>

        </thead>

        <tbody>

        @forelse($parents as $parent)

            <tr>

                <td>{{ $parent->id }}</td>

                <td>{{ $parent->parent_name }}</td>

                <td>{{ $parent->email }}</td>

                <td>{{ $parent->phone }}</td>

                <td>{{ $parent->address }}</td>

                <td>

                    <a href="{{ route('parents.edit', $parent->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('parents.destroy', $parent->id) }}"
                          method="POST"
                          style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this parent?')">

                            Delete

                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="6" class="text-center">
                    No Parents Found
                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection