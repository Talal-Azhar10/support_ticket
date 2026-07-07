@extends('layouts.app')

@section('content')

<h2>Add Ticket Category</h2>

<form action="{{ route('categories.store') }}" method="POST">

    @csrf

    <div class="mb-3">

        <label class="form-label">

            Category Name

        </label>

        <input type="text"
               name="category_name"
               class="form-control">

    </div>

    <div class="mb-3">

        <label class="form-label">

            Department

        </label>

        <select
            name="department_id"
            class="form-control">

            <option value="">

                Select Department

            </option>

            @foreach($departments as $department)

                <option value="{{ $department->id }}">

                    {{ $department->department_name }}

                </option>

            @endforeach

        </select>

    </div>

    <button class="btn btn-success">

        Save Category

    </button>

</form>

@endsection