@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Edit Parent</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('parents.update', $parent->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Parent Name</label>
            <input type="text"
                   name="parent_name"
                   class="form-control"
                   value="{{ old('parent_name', $parent->parent_name) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email', $parent->email) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text"
                   name="phone"
                   class="form-control"
                   value="{{ old('phone', $parent->phone) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address"
                      class="form-control"
                      rows="3">{{ old('address', $parent->address) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Parent
        </button>

        <a href="{{ route('parents.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection