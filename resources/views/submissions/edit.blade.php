@extends('layouts.app')

@section('content')
    <div class="row pt-2 pl-2">
        <div class="col-12 col-md-10 offset-md-1 col-lg-8 offset-lg-2">
            <h2 class="fw-bold mb-4" style="font-size: 1.8rem; letter-spacing: -0.5px;">Edit submission</h2>

            @if ($errors->any())
                <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('submissions.update', $submission->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark mb-1 d-block" style="font-size: 0.85rem;">Name</label>
                    <input type="text" name="assignment_title" class="form-control rounded-3 border-1 py-2"
                        style="background-color: #fdfdfd; border-color: #f4f4f4;"
                        value="{{ $submission->assignment_title }}" placeholder="Name">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark mb-1 d-block" style="font-size: 0.85rem;">Artist</label>
                    <input type="text" name="student_name" class="form-control rounded-3 border-1 py-2"
                        style="background-color: #fdfdfd; border-color: #f4f4f4;" value="{{ $submission->student_name }}"
                        placeholder="Artist">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-dark mb-1 d-block" style="font-size: 0.85rem;">Genre</label>
                    <input type="text" name="status" class="form-control rounded-3 border-1 py-2"
                        style="background-color: #fdfdfd; border-color: #f4f4f4;" value="{{ $submission->status }}"
                        placeholder="Genre">
                </div>

                <div class="mt-4 pt-2">
                    <button type="submit" class="btn text-secondary fw-semibold border-1 rounded-2 py-1 px-3 me-2 shadow-sm"
                        style="background-color: #fff; border-color: #ddd; font-size: 0.9rem;">Update Music</button>
                    <a href="{{ route('submissions.index') }}"
                        class="btn text-danger fw-semibold border-1 py-1 px-3 rounded-2 shadow-sm"
                        style="background-color: #fff; border-color: #f5c2c7; color: #dc3545; font-size: 0.9rem;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection