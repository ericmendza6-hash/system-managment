@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Subject Assignments</h2>
        <p class="text-muted">
            Total Assignments:
            <span class="badge bg-primary">
                {{ $assignments->count() }}
            </span>
        </p>
    </div>

    <a href="{{ route('subject-assignments.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Assign Subject
    </a>

</div>

<div class="card shadow border-0 rounded-4">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">

                    <tr>
                        <th>#</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th>Teacher</th>
                        <th width="170">Actions</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($assignments as $assignment)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $assignment->schoolClass->class_name }}</td>

                        <td>{{ $assignment->subject->subject_name }}</td>

                        <td>
                            {{ $assignment->teacher->first_name }}
                            {{ $assignment->teacher->last_name }}
                        </td>

                        <td>

                            <a href="{{ route('subject-assignments.edit',$assignment->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil"></i>

                            </a>

                            <form action="{{ route('subject-assignments.destroy',$assignment->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this assignment?')">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center">
                            No subject assignments found.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection