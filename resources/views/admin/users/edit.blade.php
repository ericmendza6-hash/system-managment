@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-pencil-square me-2"></i>
                Edit User
            </h3>

            <p class="text-muted mb-0">
                Update user account information
            </p>
        </div>

        <a href="{{ route('users.index') }}"
           class="btn btn-outline-secondary rounded-pill px-4">

            <i class="bi bi-arrow-left me-2"></i>
            Back to Users

        </a>

    </div>


    <!-- Edit Card -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0 fw-bold">
                <i class="bi bi-person-gear me-2"></i>
                Account Information
            </h5>

        </div>


        <div class="card-body p-4">

            @if($errors->any())

                <div class="alert alert-danger">

                    <strong>Please correct the following:</strong>

                    <ul class="mb-0 mt-2">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <form method="POST"
                  action="{{ route('users.update', $user->id) }}">

                @csrf
                @method('PUT')


                <div class="row g-4">


                    <!-- Full Name -->
                    <div class="col-md-6">

                        <label for="name"
                               class="form-label fw-semibold">

                            Full Name

                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $user->name) }}"
                            required
                        >

                    </div>


                    <!-- Username -->
                    <div class="col-md-6">

                        <label for="username"
                               class="form-label fw-semibold">

                            Username

                        </label>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="form-control"
                            value="{{ old('username', $user->username) }}"
                            required
                        >

                    </div>


                    <!-- Email -->
                    <div class="col-md-6">

                        <label for="email"
                               class="form-label fw-semibold">

                            Email Address

                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email', $user->email) }}"
                            required
                        >

                    </div>


                    <!-- Role -->
                    <div class="col-md-6">

                        <label for="role"
                               class="form-label fw-semibold">

                            Role

                        </label>

                        <select
                            id="role"
                            name="role"
                            class="form-select"
                            required
                        >

                            <option value="admin"
                                {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>

                            <option value="teacher"
                                {{ old('role', $user->role) == 'teacher' ? 'selected' : '' }}>
                                Teacher
                            </option>

                            <option value="student"
                                {{ old('role', $user->role) == 'student' ? 'selected' : '' }}>
                                Student
                            </option>

                            <option value="parent"
                                {{ old('role', $user->role) == 'parent' ? 'selected' : '' }}>
                                Parent
                            </option>

                            <option value="class_teacher"
                                {{ old('role', $user->role) == 'class_teacher' ? 'selected' : '' }}>
                                Class Teacher
                            </option>

                            <option value="accounts"
                                {{ old('role', $user->role) == 'accounts' ? 'selected' : '' }}>
                                Accounts
                            </option>

                            <option value="librarian"
                                {{ old('role', $user->role) == 'librarian' ? 'selected' : '' }}>
                                Librarian
                            </option>

                        </select>

                    </div>


                    <!-- Status -->
                    <div class="col-md-6">

                        <label for="status"
                               class="form-label fw-semibold">

                            Account Status

                        </label>

                        <select
                            id="status"
                            name="status"
                            class="form-select"
                            required
                        >

                            <option value="1"
                                {{ old('status', $user->status) ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ !old('status', $user->status) ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>


                </div>


                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2 mt-5">

                    <a href="{{ route('users.index') }}"
                       class="btn btn-light border rounded-pill px-4">

                        Cancel

                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary rounded-pill px-4">

                        <i class="bi bi-check-circle me-2"></i>
                        Save Changes

                    </button>

                </div>


            </form>

        </div>

    </div>

</div>

@endsection