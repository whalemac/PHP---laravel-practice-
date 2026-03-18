@extends('layouts.app')

@section('content')
<div class="row pt-2 pl-2">
    <div class="col-12 col-md-10 offset-md-1 col-lg-8 offset-lg-2">
        @if (session('success'))
            <div class="alert alert-success rounded-2 mb-4 border-0 shadow-sm" style="background-color: #d1e7dd; color: #0f5132;">
                {{ session('success') }}
            </div>
        @endif

        <h2 class="fw-bold mb-3" style="font-size: 1.8rem; letter-spacing: -0.5px;">Music</h2>
        <a href="{{ route('submissions.create') }}" class="btn btn-sm btn-outline-secondary text-dark mb-4 py-1 px-3 border-1 rounded-2 shadow-sm" style="background-color: #fff; border-color: #ddd;">Create music</a>

        @if($submissions->isEmpty())
            <div class="alert alert-secondary border-0 bg-white shadow-sm rounded-3">
                No music found.
            </div>
        @else
            @foreach($submissions as $submission)
            <div class="card mb-3 border-1 shadow-sm rounded-3" style="border-color: #f0f0f0;">
                <div class="card-body d-flex justify-content-between align-items-center py-3 px-4">
                    <div>
                        <h5 class="fw-bold text-dark mb-1" style="font-size: 1.2rem;">{{ $submission->assignment_title }}</h5>
                        <p class="text-secondary mb-0" style="font-size: 0.95rem;">{{ $submission->student_name }}</p>
                        <small class="text-secondary fw-semibold text-uppercase" style="font-size: 0.75rem;">{{ $submission->status }}</small>
                    </div>
                    <div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle py-1 px-3 rounded-2 shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #fff; border-color: #ddd; color: #333;">
                                Actions
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                <li><a class="dropdown-item py-2" href="{{ route('submissions.edit', $submission->id) }}">Edit</a></li>
                                <li>
                                    <form action="{{ route('submissions.destroy', $submission->id) }}" method="POST" onsubmit="return confirm('Delete this record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item py-2 text-danger">Delete</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @endif
    </div>
</div>
@endsection
