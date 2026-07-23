@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Students</h2>
        <p class="text-muted">Manage all registered students</p>
    </div>

    <a href="{{ route('students.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus-fill"></i> Add Student
    </a>

</div>

<div class="card border-0 shadow rounded-4">

    <div class="card-body">

        <form method="GET" action="{{ route('students.index') }}" class="row mb-4">

            <div class="col-md-5">

                <input
                    type="text"
                    class="form-control"
                    name="search"
                    placeholder="Search student..."
                    value="{{ request('search') }}">

            </div>

            <div class="col-md-2">

                <button class="btn btn-dark w-100">
                    <i class="bi bi-search"></i> Search
                </button>

            </div>

        </form>

        <table class="table table-hover align-middle">

            <thead class="table-dark">

                <tr>
                    <th>#</th>
                    <th>Admission</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Class</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

            @forelse($students as $student)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $student->admission_no }}</td>

                <td>

                    <div class="d-flex align-items-center">

                        <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center me-2"
                             style="width:40px;height:40px;">

                            {{ strtoupper(substr($student->first_name,0,1)) }}

                        </div>

                        <strong>
                            {{ $student->first_name }}
                            {{ $student->last_name }}
                        </strong>

                    </div>

                </td>

                <td>

                    @if($student->gender=="Male")

                        <span class="badge bg-primary">Male</span>

                    @else

                        <span class="badge bg-danger">Female</span>

                    @endif

                </td>

                <td>{{ $student->class }}</td>

                <td>{{ $student->parent_phone }}</td>

                <td>{{ $student->email }}</td>

                <td>

                    <a href="{{ route('students.edit',$student->id) }}"
                       class="btn btn-warning btn-sm">

                        <i class="bi bi-pencil-square"></i>

                    </a>

                    <form method="POST"
                          action="{{ route('students.destroy',$student->id) }}"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete student?')">

                            <i class="bi bi-trash"></i>

                        </button>

                    </form>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="8" class="text-center text-muted">

                    No students found.

                </td>

            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection