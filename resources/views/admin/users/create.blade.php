@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between">

            <h4 class="mb-0">Create New User</h4>

            <a href="{{ route('users.index') }}" class="btn btn-light">

                Back

            </a>

        </div>

        <div class="card-body">

            @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

            @endif

            <form action="{{ route('users.store') }}" method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Full Name</label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Username</label>

                        <input type="text"
                               name="username"
                               class="form-control"
                               value="{{ old('username') }}"
                               required>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Email Address</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Role</label>

                        <select name="role"
                                class="form-control"
                                required>

                            <option value="">Select Role</option>

                            <option value="admin">Administrator</option>

                            <option value="teacher">Teacher</option>

                            <option value="class_teacher">Class Teacher</option>

                            <option value="accounts">Accounts</option>

                            <option value="student">Student</option>

                            <option value="parent">Parent</option>

                            <option value="librarian">Librarian</option>

                        </select>

                    </div>

                </div>

                <div class="col-md-6 mb-3">

    <label class="form-label">Temporary Password</label>

    <div class="input-group">

        <input type="password"
               id="password"
               name="password"
               class="form-control"
               required>

        <button type="button"
                class="btn btn-outline-secondary"
                onclick="togglePassword('password', this)">

            👁

        </button>

    </div>

</div>

                    <div class="col-md-6 mb-3">

    <label class="form-label">Confirm Password</label>

    <div class="input-group">

        <input type="password"
               id="password_confirmation"
               name="password_confirmation"
               class="form-control"
               required>

        <button type="button"
                class="btn btn-outline-secondary"
                onclick="togglePassword('password_confirmation', this)">

            👁

        </button>

    </div>

</div>

                <div class="row">

                    <div class="col-md-6 mb-4">

                        <label class="form-label">Account Status</label>

                        <select name="status" class="form-control">

                            <option value="1">Active</option>

                            <option value="0">Inactive</option>

                        </select>

                    </div>

                </div>

                <hr>

                <div class="text-end">

                    <button class="btn btn-success">

                        Create User

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
<script>

function togglePassword(id, button)
{
    let input = document.getElementById(id);

    if (input.type === "password") {

        input.type = "text";
        button.innerHTML = "🙈";

    } else {

        input.type = "password";
        button.innerHTML = "👁";

    }
}

</script>

@endsection