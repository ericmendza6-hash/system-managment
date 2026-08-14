@extends('layouts.admin')

@section('content')

<div class="container">

    <h3 class="mb-4">Result Processing</h3>

    <div class="card">

        <div class="card-header">
            Process Examination Results
        </div>

        <div class="card-body">

            <form action="{{ route('results.process') }}" method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-5">
                        <label>Assessment</label>

                        <select name="exam_id" class="form-control" required>

                            <option value="">Select Assessment</option>

                            @foreach($exams as $exam)

                                <option value="{{ $exam->id }}">
                                    {{ $exam->name }}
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
                                    {{ $class->name }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-2">

                        <label>&nbsp;</label>

                        <button class="btn btn-primary w-100">

                            Process

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection