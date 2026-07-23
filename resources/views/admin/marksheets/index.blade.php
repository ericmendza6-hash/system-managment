@extends('admin.layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Class Mark Sheet</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('mark-sheets.show') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-5">
                        <label>Assessment</label>

                        <select name="exam_id" class="form-control" required>

                            <option value="">Select Assessment</option>

                            @foreach($exams as $examItem)

                                <option value="{{ $examItem->id }}"
                                    @isset($exam)
                                        {{ $exam->id == $examItem->id ? 'selected' : '' }}
                                    @endisset>

                                    {{ $examItem->assessment_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-5">

                        <label>Class</label>

                        <select name="class_id" class="form-control" required>

                            <option value="">Select Class</option>

                            @foreach($classes as $classItem)

                                <option value="{{ $classItem->id }}"
                                    @isset($class)
                                        {{ $class->id == $classItem->id ? 'selected' : '' }}
                                    @endisset>

                                    {{ $classItem->class_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-2 d-flex align-items-end">

                        <button class="btn btn-primary w-100">

                            Load Mark Sheet

                        </button>

                    </div>

                </div>

            </form>

        </div>
    </div>

    @isset($students)

    <div class="card mt-4 shadow">

        <div class="card-header bg-success text-white">

            <h5>

                {{ $exam->assessment_name }}

                -

                {{ $class->class_name }}

            </h5>

        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>

                        <th>#</th>

                        <th>Adm No</th>

                        <th>Student Name</th>

                        @foreach($subjects as $subject)

                            <th>{{ $subject->subject_name }}</th>

                        @endforeach

                        <th>Total</th>

                        <th>Average</th>

                    </tr>

                </thead>

                <tbody>

                @foreach($students as $student)

                    @php

                        $total = 0;
                        $count = 0;

                    @endphp

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $student->admission_no }}</td>

                        <td>{{ $student->first_name }} {{ $student->last_name }}</td>

                        @foreach($subjects as $subject)

                            @php

                                $result = \App\Models\ExamResult::where('exam_id', $exam->id)
    ->where('student_id', $student->id)
    ->where('subject_id', $subject->id)
    ->first();

                                $marks = $result ? $result->marks : null;

                                if($marks !== null){

                                    $total += $marks;
                                    $count++;

                                }

                            @endphp

                            <td class="text-center">

                                {{ $marks ?? '-' }}

                            </td>

                        @endforeach

                        <td>

                            <strong>{{ $total }}</strong>

                        </td>

                        <td>

                            <strong>

                                {{ $count ? number_format($total/$count,2) : '-' }}

                            </strong>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

    @endisset

</div>

@endsection