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

                Attendance -
                {{ $schoolClass->name }}

                @if($schoolClass->stream)

                    {{ $schoolClass->stream }}

                @endif

            </h4>

        </div>

        <div class="card-body">

            <form action="{{ route('attendance.store') }}" method="POST">

                @csrf

                <input type="hidden"
                       name="class_id"
                       value="{{ $schoolClass->id }}">

                <div class="mb-3">

                    <label>Date</label>

                    <input type="date"
                           name="attendance_date"
                           class="form-control"
                           value="{{ date('Y-m-d') }}"
                           required>

                </div>

                <table class="table table-bordered">

                    <thead>

                    <tr>

                        <th>#</th>

                        <th>Admission No</th>

                        <th>Student Name</th>

                        <th class="text-center">Present</th>

                        <th class="text-center">Absent</th>

                        <th class="text-center">Permission</th>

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

                            <td class="text-center">

                                <input type="radio"

                                       name="attendance[{{ $student->id }}]"

                                       value="Present"

                                       checked>

                            </td>

                            <td class="text-center">

                                <input type="radio"

                                       name="attendance[{{ $student->id }}]"

                                       value="Absent">

                            </td>

                            <td class="text-center">

                                <input type="radio"

                                       name="attendance[{{ $student->id }}]"

                                       value="Permission">

                            </td>

                            <td>

                                <input type="text"

                                       name="remarks[{{ $student->id }}]"

                                       class="form-control"

                                       placeholder="Reason (optional)">

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

                <button class="btn btn-success">

                    Save Attendance

                </button>

            </form>

        </div>

    </div>

</div>

@endsection