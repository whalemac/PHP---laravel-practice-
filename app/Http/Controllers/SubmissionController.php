<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function index()
    {
        $submissions = Submission::all();
        return view('submissions.index', compact('submissions'));
    }

    public function create()
    {
        return view('submissions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_name' => 'required',
            'assignment_title' => 'required',
            'status' => 'required',
        ], [
            'student_name.required' => 'artist is required',
            'assignment_title.required' => 'name is required',
            'status.required' => 'genre is required',
        ]);

        Submission::create($request->all());

        return redirect()->route('submissions.index')->with('success', 'Music created successfully');
    }

    public function edit(Submission $submission)
    {
        return view('submissions.edit', compact('submission'));
    }

    public function update(Request $request, Submission $submission)
    {
        $request->validate([
            'student_name' => 'required',
            'assignment_title' => 'required',
            'status' => 'required',
        ], [
            'student_name.required' => 'artist is required',
            'assignment_title.required' => 'name is required',
            'status.required' => 'genre is required',
        ]);

        $submission->update($request->all());

        return redirect()->route('submissions.index')->with('success', 'Music updated successfully');
    }

    public function destroy(Submission $submission)
    {
        $submission->delete();

        return redirect()->route('submissions.index')->with('success', 'Music deleted successfully');
    }
}
