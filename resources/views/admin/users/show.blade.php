@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-person-circle me-2"></i>
                User Details
            </h3>

            <p class="text-muted mb-0">
                View account information
            </p>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('users.edit', $user->id) }}"
               class="btn btn-warning rounded-pill px-4">
                <i class="bi bi-pencil-square me-2"></i>
                Edit User
            </a>

            <a href="{{ route('users.index') }}"
               class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-arrow-left me-2"></i>
                Back
            </a>

        </div>

    </div>


    <!-- User Profile Card -->
    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <div class="row">

                <!-- Profile -->
                <div class="col-md-4 text-center border-end">

                    <div class="rounded-circle bg-primary text-white
                                d-flex align-items-center justify-content-center
                                mx-auto mb-3"
                         style="width:100px;height:100px;font-size:40px;">

                        {{ strtoupper(substr($user->name, 0, 1)) }}

                    </div>

                    <h4 class="fw-bold mb-1">
                        {{ $user->name }}
                    </h4>

                    <p class="text-muted mb-3">
                        {{ $user->email }}
                    </p>

                    @if($user->status)
                        <span class="badge bg-success px-3 py-2 rounded-pill">
                            <i class="bi bi-check-circle me-1"></i>
                            Active
                        </span>
                    @else
                        <span class="badge bg-danger px-3 py-2 rounded-pill">
                            <i class="bi bi-x-circle me-1"></i>
                            Inactive
                        </span>
                    @endif

                </div>


                <!-- Account Information -->
                <div class="col-md-8">

                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-person-vcard me-2"></i>
                        Account Information
                    </h5>

                    <div class="row g-4">

                        <!-- Name -->
                        <div class="col-md-6">

                            <small class="text-muted">
                                Full Name
                            </small>

                            <div class="fw-semibold mt-1">
                                {{ $user->name }}
                            </div>

                        </div>


                        <!-- Username -->
                        <div class="col-md-6">

                            <small class="text-muted">
                                Username
                            </small>

                            <div class="fw-semibold mt-1">
                                {{ $user->username ?? 'Not set' }}
                            </div>

                        </div>


                        <!-- Email -->
                        <div class="col-md-6">

                            <small class="text-muted">
                                Email Address
                            </small>

                            <div class="fw-semibold mt-1">
                                {{ $user->email }}
                            </div>

                        </div>


                        <!-- Role -->
                        <div class="col-md-6">

                            <small class="text-muted">
                                Role
                            </small>

                            <div class="mt-1">

                                <span class="badge bg-primary px-3 py-2">
                                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                </span>

                            </div>

                        </div>


                        <!-- Last Login -->
                        <div class="col-md-6">

                            <small class="text-muted">
                                Last Login
                            </small>

                            <div class="fw-semibold mt-1">

                                @if($user->last_login_at)
                                    {{ \Carbon\Carbon::parse($user->last_login_at)->format('d M Y, h:i A') }}
                                @else
                                    <span class="text-muted">
                                        Never logged in
                                    </span>
                                @endif

                            </div>

                        </div>


                        <!-- Password Status -->
                        <div class="col-md-6">

                            <small class="text-muted">
                                Password Status
                            </small>

                            <div class="mt-1">

                                @if($user->password_changed)

                                    <span class="badge bg-success">
                                        Password Changed
                                    </span>

                                @else

                                    <span class="badge bg-warning text-dark">
                                        Password Change Required
                                    </span>

                                @endif

                            </div>

                        </div>


                        <!-- Created -->
                        <div class="col-md-6">

                            <small class="text-muted">
                                Account Created
                            </small>

                            <div class="fw-semibold mt-1">
                                {{ $user->created_at->format('d M Y, h:i A') }}
                            </div>

                        </div>


                        <!-- Updated -->
                        <div class="col-md-6">

                            <small class="text-muted">
                                Last Updated
                            </small>

                            <div class="fw-semibold mt-1">
                                {{ $user->updated_at->format('d M Y, h:i A') }}
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection