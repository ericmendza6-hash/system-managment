@extends('admin.layouts.app')

@section('content')

<h1>Edit Teacher</h1>

<form action="{{ route('teachers.update',$teacher->id) }}" method="POST">

@csrf
@method('PUT')

<p>Employee Number</p>
<input type="text" name="employee_no" value="{{ $teacher->employee_no }}">

<p>First Name</p>
<input type="text" name="first_name" value="{{ $teacher->first_name }}">

<p>Last Name</p>
<input type="text" name="last_name" value="{{ $teacher->last_name }}">

<p>Gender</p>
<select name="gender">
    <option value="Male" {{ $teacher->gender=='Male' ? 'selected' : '' }}>Male</option>
    <option value="Female" {{ $teacher->gender=='Female' ? 'selected' : '' }}>Female</option>
</select>

<p>Phone</p>
<input type="text" name="phone" value="{{ $teacher->phone }}">

<p>Email</p>
<input type="email" name="email" value="{{ $teacher->email }}">

<p>Subject</p>
<input type="text" name="subject" value="{{ $teacher->subject }}">

<p>Assigned Class</p>
<input type="text" name="assigned_class" value="{{ $teacher->assigned_class }}">

<p>Date Employed</p>
<input type="date" name="date_employed" value="{{ $teacher->date_employed }}">

<br><br>

<button type="submit">
    Update Teacher
</button>

</form>

@endsection