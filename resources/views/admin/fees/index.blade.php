@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Student Fee Accounts</h2>
        <p class="text-muted">Search and manage student fee payments</p>
    </div>

</div>

<div class="card shadow border-0 rounded-4">

    <div class="card-body">

        <form method="GET" action="{{ route('fees.index') }}" class="row mb-4">

            <div class="col-md-6">
                <input
                    type="text"
                    class="form-control"
                    name="search"
                    placeholder="Search by name or admission number..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-md-2">
                <button class="btn btn-primary w-100">
                    Search
                </button>
            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead class="table-dark">

                    <tr>
                        <th>#</th>
                        <th>Admission No</th>
                        <th>Student</th>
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

                        <td>{{ $student->class }}</td>

                        <td>

                            <a href="{{ route('fees.show',$student->id) }}"
                               class="btn btn-success btn-sm">

                                💰 Open Account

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