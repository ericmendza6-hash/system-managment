@extends('admin.layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header bg-success text-white">

            <h4>Results Processing</h4>

        </div>

        <div class="card-body">

            <form>

                <div class="mb-3">

                    <label>Assessment</label>

                    <select class="form-control">

                        @foreach($exams as $exam)

                            <option>{{ $exam->assessment_name }}</option>

                        @endforeach

                    </select>

                </div>

                <button class="btn btn-success">

                    Process Results

                </button>

            </form>

        </div>

    </div>

</div>

@endsection