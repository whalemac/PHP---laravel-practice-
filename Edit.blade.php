@extends('layouts.app')

@section('content')

    <div class="page-header">
        <h1>Edit Submission</h1>
    </div>

    <div class="form-card">
        <form action="{{ route('submissions.update', $submission) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Student Name --}}
            <div class="form-group">
                <label for="student_name">
                    Student Name <span class="required">*</span>
                </label>
                <input type="text" id="student_name" name="student_name"
                    value="{{ old('student_name', $submission->student_name) }}" placeholder="Enter student name"
                    class="{{ $errors->has('student_name') ? 'is-invalid' : '' }}">
                @error('student_name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Assignment Title --}}
            <div class="form-group">
                <label for="assignment_title">
                    Assignment Title <span class="required">*</span>
                </label>
                <input type="text" id="assignment_title" name="assignment_title"
                    value="{{ old('assignment_title', $submission->assignment_title) }}"
                    placeholder="Enter assignment title" class="{{ $errors->has('assignment_title') ? 'is-invalid' : '' }}">
                @error('assignment_title')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Status --}}
            <div class="form-group">
                <label for="status">
                    Status <span class="required">*</span>
                </label>
                <select id="status" name="status" class="{{ $errors->has('status') ? 'is-invalid' : '' }}">
                    <option value="">-- Select Status --</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" {{ old('status', $submission->status) === $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Submission</button>
                <a href="{{ route('submissions.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

@endsection