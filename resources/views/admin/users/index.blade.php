@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">User Management</h4>

            <a href="{{ route('users.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle"></i> Add User
            </a>

        </div>

        <div class="card-body">

            <div class="row mb-3">

                <div class="col-md-4">

                    <input type="text"
                           id="searchUser"
                           class="form-control"
                           placeholder="Search user...">

                </div>

                <div class="col-md-3">

                    <select id="roleFilter" class="form-control">

                        <option value="">All Roles</option>

                        <option>Administrator</option>
                        <option>Teacher</option>
                        <option>Class Teacher</option>
                        <option>Accounts</option>
                        <option>Student</option>
                        <option>Parent</option>
                        <option>Librarian</option>

                    </select>

                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-hover" id="usersTable">

                    <thead class="table-dark">

                    <tr>

                        <th>#</th>

                        <th>Name</th>

                        <th>Username</th>

                        <th>Email</th>

                        <th>Role</th>

                        <th>Status</th>

                        <th>Last Login</th>

                        <th width="260">Actions</th>

                    </tr>

                    </thead>

                    <tbody>

                    @forelse($users as $user)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $user->name }}</td>

                        <td>{{ $user->username }}</td>

                        <td>{{ $user->email }}</td>

                        <td class="role">

                            {{ ucwords(str_replace('_',' ',$user->role)) }}

                        </td>

                        <td>

                            @if($user->status)

                                <span class="badge bg-success">

                                    Active

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    Disabled

                                </span>

                            @endif

                        </td>

                        <td>

                            {{ $user->last_login_at ?? 'Never' }}

                        </td>

                        <td>

                            <a href="{{ route('users.show',$user) }}"
                               class="btn btn-info btn-sm">

                                View

                            </a>

                            <a href="{{ route('users.edit',$user) }}"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                         <a href="{{ route('users.reset-password', $user) }}"
   class="btn btn-secondary btn-sm">

    Reset Password

</a>


                            <form action="{{ route('users.destroy',$user) }}"
                                  method="POST"
                                  style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this user?')">

                                    Delete

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="8" class="text-center">

                            No users found.

                        </td>

                    </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            {{ $users->links() }}

        </div>

    </div>

</div>

<script>

const search=document.getElementById('searchUser');

const role=document.getElementById('roleFilter');

function filterUsers(){

let filter=search.value.toLowerCase();

let roleValue=role.value.toLowerCase();

let rows=document.querySelectorAll("#usersTable tbody tr");

rows.forEach(function(row){

let text=row.innerText.toLowerCase();

let roleText=row.querySelector(".role")?.innerText.toLowerCase() || "";

let searchMatch=text.includes(filter);

let roleMatch=roleValue=="" || roleText==roleValue;

row.style.display=(searchMatch && roleMatch) ? "" : "none";

});

}

search.addEventListener('keyup',filterUsers);

role.addEventListener('change',filterUsers);

</script>

@endsection