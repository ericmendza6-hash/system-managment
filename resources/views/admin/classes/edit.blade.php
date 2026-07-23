@extends('admin.layouts.app')

@section('content')

<h1>Edit Class</h1>

<form action="{{ route('classes.update',$schoolClass->id) }}" method="POST">

@csrf
@method('PUT')

<p>Class Name</p>
<input type="text" name="class_name"
value="{{ $schoolClass->class_name }}">

<p>Class Teacher</p>
<input type="text" name="class_teacher"
value="{{ $schoolClass->class_teacher }}">

<p>Stream</p>
<input type="text" name="stream"
value="{{ $schoolClass->stream }}">

<p>Capacity</p>
<input type="number" name="capacity"
value="{{ $schoolClass->capacity }}">

<br><br>

<button type="submit">
    Update Class
</button>

</form>

@endsection