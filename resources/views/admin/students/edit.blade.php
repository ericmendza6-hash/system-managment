@extends('admin.layouts.app')

@section('content')

<h1>Edit Student</h1>

<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')

    <p>Admission Number</p>
    <input type="text" name="admission_no" value="{{ $student->admission_no }}" required>

    <p>First Name</p>
    <input type="text" name="first_name" value="{{ $student->first_name }}" required>

    <p>Last Name</p>
    <input type="text" name="last_name" value="{{ $student->last_name }}" required>

    <p>Gender</p>
    <select name="gender" required>
        <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male</option>
        <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>Female</option>
    </select>

    <p>Date of Birth</p>
    <input type="date" name="date_of_birth" value="{{ $student->date_of_birth }}" required>

     <div class="col-md-6 mb-3">
    <label class="form-label">Class</label>

    <div class="mb-3">
    <label class="form-label">Class</label>

    <select name="class" class="form-select" required>

        @foreach($classes as $class)

            <option value="{{ $class->class_name }}"
                {{ $student->class == $class->class_name ? 'selected' : '' }}>
                {{ $class->class_name }}
            </option>

        @endforeach

    </select>
</div>

</div>

    <p>Parent Phone</p>
    <input type="text" name="parent_phone" value="{{ $student->parent_phone }}" required>

    <p>Email</p>
    <input type="email" name="email" value="{{ $student->email }}">

    <br><br>

    <button type="submit">Update Student</button>

    <a href="{{ route('students.index') }}">Cancel</a>

</form>

@endsection