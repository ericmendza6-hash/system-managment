@extends('admin.layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4>Report Cards</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('report-cards.generate') }}" method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-5">

                        <label>Assessment</label>

                        <select name="exam_id" class="form-control" required>

                            <option value="">Select Assessment</option>

                            @foreach($exams as $exam)

                                <option value="{{ $exam->id }}">
                                    {{ $exam->assessment_name }}
                                    -
                                    {{ $exam->term }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-5">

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

                    <div class="col-md-2 d-flex align-items-end">

                        <button class="btn btn-success w-100">

                            Generate

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>
@isset($students)

<div class="card mt-4 shadow">

    <div class="card-header bg-success text-white">
        <h5>
            {{ $exam->assessment_name }} - {{ $class->class_name }}
        </h5>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">

            <thead class="table-dark">

                <tr>
                    <th>#</th>
                    <th>Admission No</th>
                    <th>Student</th>
                    <th>Total</th>
                    <th>Average</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

            @foreach($students as $student)

                @php

                    $results = \App\Models\ExamResult::where('exam_id',$exam->id)
                        ->where('student_id',$student->id)
                        ->get();

                    $total = $results->sum('marks');

                    $average = $results->count()
                        ? round($total / $results->count(),2)
                        : 0;

                @endphp

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $student->admission_no }}</td>

                    <td>{{ $student->first_name }} {{ $student->last_name }}</td>

                    <td>{{ $total }}</td>

                    <td>{{ $average }}</td>

                    <td>

                        <a href="{{ route('report-cards.show', [$student->id,$exam->id]) }}"
                           class="btn btn-primary btn-sm">

                            View Report Card

                        </a>

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

@endisset

@endsection