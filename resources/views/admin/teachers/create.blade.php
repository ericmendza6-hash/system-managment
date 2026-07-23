@extends('admin.layouts.app')

@section('content')

<div class="card shadow border-0 rounded-4">

    <div class="card-header bg-primary text-white">
        <h4>Add Teacher</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('teachers.store') }}" method="POST">

            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Employee Number</label>
<input type="text" name="employee_no" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Subject</label>
                    <input type="text" name="subject" class="form-control" required>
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

                    <select name="gender" class="form-select">
                        <option>Male</option>
                        <option>Female</option>
                    </select>

                </div>

                <div class="col-md-6 mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
    <label>Assigned Class</label>

    <select name="assigned_class" class="form-select">
        <option value="">Select Class</option>

        @foreach($classes as $class)
            <option value="{{ $class->class_name ?? $class->name }}">
                {{ $class->class_name ?? $class->name }}
            </option>
        @endforeach

    </select>
</div>

            </div>

            <button class="btn btn-success">
                Save Teacher
            </button>

            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection