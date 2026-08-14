@extends('layouts.guest')

@section('content')

<div class="row min-vh-100 g-0">

    <!-- LEFT SIDE -->
    <div class="col-md-6 d-none d-md-flex bg-primary text-white justify-content-center align-items-center">

        <div class="text-center">

            <img
                src="{{ asset('images/logo.png') }}"
                width="120"
                class="mb-3"
                alt="School Logo"
            >

            <h1 class="mt-3 fw-bold">
                SCHOOL ERP
            </h1>

            <h4>
                CBC School Management System
            </h4>

            <p class="mt-3">
                Students • Teachers • Attendance • Exams • Fees
            </p>

        </div>

    </div>


    <!-- RIGHT SIDE -->
    <div class="col-md-6 d-flex justify-content-center align-items-center bg-light">

        <div class="card shadow-lg p-5 border-0" style="width: 450px;">

            <h2 class="text-center mb-3">
                Forgot Password?
            </h2>

            <p class="text-muted text-center mb-4">
                Enter your email address and we will send you
                a password reset link.
            </p>


            {{-- Status Message --}}
            @if (session('status'))

                <div class="alert alert-success">
                    {{ session('status') }}
                </div>

            @endif


            {{-- Validation Errors --}}
            @if($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <form method="POST" action="{{ route('password.email') }}">

                @csrf


                <!-- EMAIL -->
                <div class="mb-4">

                    <label for="email" class="form-label">
                        Email Address
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                        autofocus
                    >

                </div>


                <!-- SEND BUTTON -->
                <button
                    type="submit"
                    class="btn btn-primary w-100"
                >
                    <i class="bi bi-envelope me-2"></i>
                    Email Password Reset Link
                </button>


                <!-- BACK TO LOGIN -->
                <div class="text-center mt-3">

                    <a
                        href="{{ route('login') }}"
                        class="text-decoration-none"
                    >
                        ← Back to Login
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection