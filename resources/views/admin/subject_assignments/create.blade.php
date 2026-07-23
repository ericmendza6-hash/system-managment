@extends('admin.layouts.app')

@section('content')

<div class="container">

    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                <i class="bi bi-diagram-3"></i> Assign Subject
            </h4>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('subject-assignments.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Class</label>

                    <select name="class_id" class="form-select" required>
                        <option value="">Select Class</option>

                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">
                                {{ $class->class_name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Subject</label>

                    <select name="subject_id" class="form-select" required>
                        <option value="">Select Subject</option>

                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}">
                                {{ $subject->subject_name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Teacher</label>

                    <select name="teacher_id" class="form-select" required>
                        <option value="">Select Teacher</option>

                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">
                                {{ $teacher->first_name }} {{ $teacher->last_name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <button class="btn btn-success">
                    <i class="bi bi-check-circle"></i>
                    Assign Subject
                </button>

                <a href="{{ route('subject-assignments.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</div>

@endsection