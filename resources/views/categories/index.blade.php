@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

    <h2>Ticket Categories</h2>

    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        Add Category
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
            <th>Category Name</th>
            <th>Department</th>
            <th width="200">Action</th>
        </tr>

    </thead>

    <tbody>

    @forelse($categories as $category)

        <tr>

            <td>{{ $category->id }}</td>

            <td>{{ $category->category_name }}</td>

            <td>{{ $category->department->department_name }}</td>

            <td>

                <a href="{{ route('categories.edit',$category->id) }}"
                   class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form action="{{ route('categories.destroy',$category->id) }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete Category?')">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="4" class="text-center">

                No Categories Found

            </td>

        </tr>

    @endforelse

    </tbody>

</table>

@endsection