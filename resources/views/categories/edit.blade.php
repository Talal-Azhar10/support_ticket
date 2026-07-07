@extends('layouts.app')

@section('content')

<h2>Edit Ticket Category</h2>

<form action="{{ route('categories.update',$category->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label class="form-label">Category Name</label>

        <input type="text"
               name="category_name"
               class="form-control"
               value="{{ $category->category_name }}">

    </div>

    <div class="mb-3">

        <label class="form-label">Department</label>

        <select name="department_id" class="form-control">

            @foreach($departments as $department)

                <option value="{{ $department->id }}"
                    {{ $department->id == $category->department_id ? 'selected' : '' }}>

                    {{ $department->department_name }}

                </option>

            @endforeach

        </select>

    </div>

    <button class="btn btn-primary">
        Update Category
    </button>

    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
        Back
    </a>

</form>

@endsection