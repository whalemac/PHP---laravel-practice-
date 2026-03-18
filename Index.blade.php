@extends('layouts.app')

@section('content')

    <div class="page-header">
        <h1>All Submissions</h1>
        <a href="{{ route('submissions.create') }}" class="btn btn-primary">
            + New Submission
        </a>
    </div>

    <div class="card">
        @if ($submissions->isEmpty())
            <div class="empty">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0120 9.414V19a2 2 0 01-2 2z" />
                </svg>
                <p>No submission records yet. <a href="{{ route('submissions.create') }}" style="color:#1e40af;">Create one</a>.
                </p>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student Name</th>
                        <th>Assignment Title</th>
                        <th>Status</th>
                        <th>Date Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($submissions as $index => $submission)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $submission->student_name }}</strong></td>
                            <td>{{ $submission->assignment_title }}</td>
                            <td>
                                <span class="badge badge-{{ $submission->status }}">
                                    {{ ucfirst($submission->status) }}
                                </span>
                            </td>
                            <td>{{ $submission->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('submissions.edit', $submission) }}" class="btn btn-warning">Edit</a>

                                    <form action="{{ route('submissions.destroy', $submission) }}" method="POST"
                                        onsubmit="return confirm('Delete this submission record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

@endsection