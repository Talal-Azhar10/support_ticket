<table class="table table-bordered">

    <thead>
        <tr>
            <th>ID</th>
            <th>Department Name</th>
            <th width="200">Action</th>
        </tr>
    </thead>

    <tbody>

    @forelse($departments as $department)

        <tr>
            <td>{{ $department->id }}</td>
            <td>{{ $department->department_name }}</td>

            <td>

                <a href="{{ route('departments.edit', $department->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('departments.destroy', $department->id) }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete Department?')">

                        Delete

                    </button>

                </form>

            </td>
        </tr>

    @empty

        <tr>
            <td colspan="3" class="text-center">
                No Departments Found
            </td>
        </tr>

    @endforelse

    </tbody>

</table>