@extends('admin.layouts.app')

@section('content')

<div class="container">

    <div class="card shadow border-0">

        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">
                <i class="bi bi-pencil-square"></i> Edit Subject Assignment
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

            <form action="{{ route('subject-assignments.update', $subjectAssignment->id) }}" method="POST">

                @csrf
                @method('PUT')

                <!-- Class -->
                <div class="mb-3">
                    <label class="form-label">Class</label>

                    <select name="class_id" class="form-select" required>

                        @foreach($classes as $class)

                            <option value="{{ $class->id }}"
                                {{ $subjectAssignment->class_id == $class->id ? 'selected' : '' }}>

                                {{ $class->class_name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- Subject -->
                <div class="mb-3">
                    <label class="form-label">Subject</label>

                    <select name="subject_id" class="form-select" required>

                        @foreach($subjects as $subject)

                            <option value="{{ $subject->id }}"
                                {{ $subjectAssignment->subject_id == $subject->id ? 'selected' : '' }}>

                                {{ $subject->subject_name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- Teacher -->
                <div class="mb-3">
                    <label class="form-label">Teacher</label>

                    <select name="teacher_id" class="form-select" required>

                        @foreach($teachers as $teacher)

                            <option value="{{ $teacher->id }}"
                                {{ $subjectAssignment->teacher_id == $teacher->id ? 'selected' : '' }}>

                                {{ $teacher->first_name }} {{ $teacher->last_name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <button class="btn btn-success">
                    <i class="bi bi-check-circle"></i>
                    Update Assignment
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