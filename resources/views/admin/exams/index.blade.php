@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">
                <i class="bi bi-journal-check"></i>
                Assessment Setup
            </h2>
            <p class="text-muted">
                Create and manage school assessments.
            </p>
        </div>

        <a href="{{ route('exams.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            New Assessment
        </a>

    </div>

    <div class="card shadow border-0">

        <div class="card-body">

            <table class="table table-hover align-middle">

                <thead class="table-dark">

                    <tr>
                        <th>#</th>
                        <th>Assessment</th>
                        <th>Academic Year</th>
                        <th>Term</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th width="180">Action</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($exams as $exam)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $exam->assessment_name }}</strong>
                        </td>

                        <td>{{ $exam->academic_year }}</td>

                        <td>{{ $exam->term }}</td>

                        <td>{{ $exam->start_date }}</td>

                        <td>{{ $exam->end_date }}</td>

                        <td>

                            @if($exam->status=='Open')

                                <span class="badge bg-success">
                                    Open
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Closed
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('exams.edit',$exam->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil-square"></i>

                            </a>

                            <form action="{{ route('exams.destroy',$exam->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Delete this assessment?')"
                                    class="btn btn-danger btn-sm">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8" class="text-center text-muted">

                            No assessments created.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection