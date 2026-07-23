@extends('admin.layouts.app')

@section('content')

<h1>Classes</h1>

<br>

<a href="{{ route('classes.create') }}"
style="background:#0d6efd;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">
    + Add Class
</a>

<br><br>

<form method="GET" action="{{ route('classes.index') }}">
    <input type="text" name="search" placeholder="Search class..."
           value="{{ request('search') }}">

    <button type="submit">🔍 Search</button>
</form>

<br>

<table border="1" width="100%" cellpadding="10" cellspacing="0">

<tr style="background:#0d6efd;color:white;">
    <th>Class Name</th>
    <th>Class Teacher</th>
    <th>Stream</th>
    <th>Capacity</th>
    <th>Actions</th>
</tr>

@forelse($classes as $class)

<tr>
    <td>{{ $class->class_name }}</td>
    <td>{{ $class->class_teacher }}</td>
    <td>{{ $class->stream }}</td>
    <td>{{ $class->capacity }}</td>

    <td>
        <a href="{{ route('classes.edit',$class->id) }}">✏ Edit</a>

        <form action="{{ route('classes.destroy',$class->id) }}"
              method="POST"
              style="display:inline;">
            @csrf
            @method('DELETE')

            <button type="submit"
            onclick="return confirm('Delete this class?')">
                🗑 Delete
            </button>
        </form>

    </td>

</tr>

@empty

<tr>
    <td colspan="5" align="center">
        No classes found.
    </td>
</tr>

@endforelse

</table>

@endsection