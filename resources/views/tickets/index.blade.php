@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Support Tickets</h2>

        <a href="{{ route('tickets.create') }}" class="btn btn-primary">
            Create Ticket
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Ticket No</th>
                <th>Student</th>
                <th>Category</th>
                <th>Department</th>
                <th>Subject</th>
                <th>Priority</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

        @forelse($tickets as $ticket)

            <tr>

                <td>{{ $ticket->id }}</td>

                <td>{{ $ticket->ticket_number }}</td>

                <td>{{ $ticket->student->student_name ?? '-' }}</td>

                <td>{{ $ticket->category->category_name ?? '-' }}</td>

                <td>{{ $ticket->department->department_name ?? '-' }}</td>

                <td>{{ $ticket->subject }}</td>

                <td>{{ $ticket->priority }}</td>

                <td style="min-width:170px;">

                    <form action="{{ route('tickets.status', $ticket->id) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <select
                            name="status"
                            class="form-select form-select-sm"
                            onchange="this.form.submit()">

                            <option value="Open"
                                {{ $ticket->status == 'Open' ? 'selected' : '' }}>
                                Open
                            </option>

                            <option value="In Progress"
                                {{ $ticket->status == 'In Progress' ? 'selected' : '' }}>
                                In Progress
                            </option>

                            <option value="On Hold"
                                {{ $ticket->status == 'On Hold' ? 'selected' : '' }}>
                                On Hold
                            </option>

                            <option value="Resolved"
                                {{ $ticket->status == 'Resolved' ? 'selected' : '' }}>
                                Resolved
                            </option>

                            <option value="Closed"
                                {{ $ticket->status == 'Closed' ? 'selected' : '' }}>
                                Closed
                            </option>

                        </select>

                    </form>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="8" class="text-center">
                    No Tickets Found
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection