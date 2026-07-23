@extends('admin.layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h4>Marks Entry</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('exam-results.create') }}" method="GET">

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label>Assessment</label>

                        <select name="exam_id" class="form-control" required>

                            <option value="">Select Assessment</option>

                            @foreach($exams as $exam)

                                <option value="{{ $exam->id }}">

                                    {{ $exam->assessment_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>Class</label>

                        <select name="class_id" class="form-control" required>

                            <option value="">Select Class</option>

                            @foreach($classes as $class)

                                <option value="{{ $class->id }}">

                                    {{ $class->class_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>Subject</label>

                        <select name="subject_id" class="form-control" required>

                            <option value="">Select Subject</option>

                            @foreach($subjects as $subject)

                                <option value="{{ $subject->id }}">

                                    {{ $subject->subject_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>

                <button class="btn btn-primary">

                    Load Students

                </button>

            </form>

        </div>

    </div>

</div>

@endsection