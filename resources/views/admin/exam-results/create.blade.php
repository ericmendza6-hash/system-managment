@extends('admin.layouts.app')

@section('content')

<div class="container">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <h4>
                Marks Entry -
                {{ $exam->assessment_name }}
            </h4>

            <small>
                {{ $schoolClass->class_name }} |
                {{ $subject->subject_name }}
            </small>

        </div>

        <div class="card-body">

            <form action="{{ route('exam-results.store') }}" method="POST">

                @csrf

                <input type="hidden" name="exam_id" value="{{ $exam->id }}">
                <input type="hidden" name="class_id" value="{{ $schoolClass->id }}">
                <input type="hidden" name="subject_id" value="{{ $subject->id }}">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                        <tr>
                            <th>#</th>
                            <th>Admission No</th>
                            <th>Student Name</th>
                            <th width="120">Marks</th>
                            <th>Remarks</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($students as $student)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $student->admission_no }}</td>

                            <td>

                                {{ $student->first_name }}
                                {{ $student->last_name }}

                            </td>

                            <td>

                                <input
                                    type="number"
                                    name="marks[{{ $student->id }}]"
                                    class="form-control"
                                    min="0"
                                    max="100"
                                    required>

                            </td>

                            <td>

                                <input
                                    type="text"
                                    name="remarks[{{ $student->id }}]"
                                    class="form-control"
                                    placeholder="Optional">

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

                <button class="btn btn-success">

                    <i class="bi bi-save"></i>

                    Save Marks

                </button>

            </form>

        </div>

    </div>

</div>

@endsection