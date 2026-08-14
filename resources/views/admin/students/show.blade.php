@extends('admin.layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">Student Profile</h3>

    <div class="card">

        <div class="card-body">

            <table class="table">

                <tr>
                    <th>Admission No</th>
                    <td>{{ $student->admission_no }}</td>
                </tr>

                <tr>
                    <th>Name</th>
                    <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                </tr>

                <tr>
                    <th>Gender</th>
                    <td>{{ $student->gender }}</td>
                </tr>

                <tr>
                    <th>Class</th>
                    <td>{{ $student->schoolClass->class_name ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Stream</th>
                    <td>{{ $student->stream }}</td>
                </tr>

                <tr>
                    <th>Phone</th>
                    <td>{{ $student->parent_phone }}</td>
                </tr>

            </table>

            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                Back
            </a>

        </div>

    </div>

</div>

@endsection