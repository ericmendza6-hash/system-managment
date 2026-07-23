@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Subjects</h2>
        <p class="text-muted">
            Total Subjects:
            <span class="badge bg-primary">{{ $subjects->count() }}</span>
        </p>
    </div>

    <a href="{{ route('subjects.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Subject
    </a>

</div>

<div class="card shadow border-0 rounded-4">

    <div class="card-body">

        <form method="GET" action="{{ route('subjects.index') }}" class="row mb-3">

            <div class="col-md-4">
                <input
                    type="text"
                    class="form-control"
                    name="search"
                    placeholder="Search subject..."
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

                <thead class="table-primary">

                    <tr>
                        <th>#</th>
                        <th>Subject Code</th>
                        <th>Subject Name</th>
                        <th width="170">Actions</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($subjects as $subject)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <span class="badge bg-dark">
                                {{ $subject->subject_code }}
                            </span>
                        </td>

                        <td>
                            <strong>{{ $subject->subject_name }}</strong>
                        </td>

                        <td>

                            <a href="{{ route('subjects.edit',$subject->id) }}"
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('subjects.destroy',$subject->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this subject?')">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4" class="text-center text-muted">
                            No subjects found.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection