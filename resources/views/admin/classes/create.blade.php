@extends('admin.layouts.app')

@section('content')

<h1>Add Class</h1>

<form action="{{ route('classes.store') }}" method="POST">
    @csrf

    <p>Class Name</p>
    <input type="text" name="class_name" class="form-control">

    <p class="mt-3">Class Teacher</p>
    <input type="text" name="class_teacher" class="form-control">

    <p class="mt-3">Stream</p>
    <input type="text" name="stream" class="form-control">

    <p class="mt-3">Capacity</p>
    <input type="number" name="capacity" value="40" class="form-control">

    <br>

    <button type="submit" class="btn btn-primary">
        Save Class
    </button>

    <a href="{{ route('classes.index') }}" class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection