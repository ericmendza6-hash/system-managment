@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Teachers</h2>
        <p class="text-muted">Manage all teachers</p>
    </div>

    <a href="{{ route('teachers.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus-fill"></i> Add Teacher
    </a>

</div>

<div class="card shadow border-0 rounded-4">

    <div class="card-body">

        <form method="GET" action="{{ route('teachers.index') }}" class="row mb-4">

            <div class="col-md-5">
                <input
                    type="text"
                    class="form-control"
                    name="search"
                    placeholder="Search teacher..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-md-2">
                <button class="btn btn-dark w-100">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">

                    <tr>
                        <th>#</th>
                        <th>employee_no</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Subject</th>
                        <th>Assigned_class</th>
                        <th width="150">Actions</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($teachers as $teacher)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $teacher->employee_no }}</td>

                        <td>
                            <strong>
                                {{ $teacher->first_name }}
                                {{ $teacher->last_name }}
                            </strong>
                        </td>

                        <td>
                            <span class="badge bg-info">
                                {{ $teacher->gender }}
                            </span>
                        </td>

                        <td>{{ $teacher->phone }}</td>

                        <td>{{ $teacher->subject }}</td>

                        <td>{{ $teacher->assigned_class }}</td>

                        <td>

                            <a href="{{ route('teachers.edit',$teacher->id) }}"
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('teachers.destroy',$teacher->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this teacher?')">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8" class="text-center">

                            No teachers found.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection