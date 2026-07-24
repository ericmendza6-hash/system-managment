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
            <h4>Process Examination Results</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('results.process') }}" method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-10">

                        <label>Select Assessment</label>

                        <select name="exam_id" class="form-control" required>

                            <option value="">Choose Assessment</option>

                            @foreach($exams as $exam)

                                <option value="{{ $exam->id }}">
                                    {{ $exam->assessment_name }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-2 d-flex align-items-end">

                        <button class="btn btn-success w-100">

                            Process

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection