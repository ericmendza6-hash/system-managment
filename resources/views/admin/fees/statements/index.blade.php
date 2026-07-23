@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Fee Statements</h3>
    </div>

    <div class="card shadow">

        <div class="card-header">
            <form method="GET" action="{{ route('fee-statements.index') }}">
                <div class="row">
                    <div class="col-md-6">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search by Admission No or Student Name..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-primary">
                            Search
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Admission No</th>
                        <th>Student Name</th>
                        <th>Class</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($students as $student)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $student->admission_no }}</td>

                        <td>
                            {{ $student->first_name }}
                            {{ $student->last_name }}
                        </td>

                        <td>
                            {{ optional($student->schoolClass)->class_name ?? 'N/A' }}
                        </td>

                        <td>

                            <a href="{{ route('fee-statements.show',$student->id) }}"
                               class="btn btn-success btn-sm">

                                View Statement

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center">
                            No students found.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection