@extends('admin.layouts.app')

@section('content')

<div class="card shadow border-0 rounded-4">

    <div class="card-header bg-primary text-white">
        <h4>Add Student</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Admission Number</label>
                    <input type="text" name="admission_no" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>First Name</label>
                    <input type="text" name="first_name" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Last Name</label>
                    <input type="text" name="last_name" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">Select Gender</option>
                        <option>Male</option>
                        <option>Female</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Class</label>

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
    <label>Stream</label>

    <select name="stream" class="form-control">

        <option value="">Select Stream</option>

        <option value="Blue">Blue</option>
        <option value="Red">Red</option>
        <option value="Green">Green</option>
        <option value="Yellow">Yellow</option>

    </select>

</div>

                <div class="col-md-6 mb-3">
                    <label>Parent Phone</label>
                    <input type="text" name="parent_phone" class="form-control">
                </div>

            <button class="btn btn-success">
                Save Student
            </button>

            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection