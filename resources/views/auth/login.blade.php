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

            <h2 class="text-center mb-4">
                Login
            </h2>


            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif


            {{-- General Error --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif


            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="alert alert-danger">

                    <strong>Login failed.</strong>

                    <ul class="mb-0 mt-2">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>
            @endif


            <form method="POST" action="{{ route('login') }}">

                @csrf


                <!-- EMAIL -->
                <div class="mb-3">

                    <label for="email" class="form-label">
                        Email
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


                <!-- PASSWORD -->
                <div class="mb-2">

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                    >

                </div>


                <!-- FORGOT PASSWORD -->
                <div class="text-end mb-3">

                    @if (Route::has('password.request'))

                        <a
                            href="{{ route('password.request') }}"
                            class="text-decoration-none small"
                        >
                            Forgot your password?
                        </a>

                    @endif

                </div>


                <!-- REMEMBER ME -->
                <div class="mb-3 form-check">

                    <input
                        type="checkbox"
                        name="remember"
                        class="form-check-input"
                        id="remember"
                    >

                    <label
                        class="form-check-label"
                        for="remember"
                    >
                        Remember me
                    </label>

                </div>


                <!-- LOGIN BUTTON -->
                <div class="mb-3">

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >
                        Sign In
                    </button>

                </div>


            </form>

        </div>

    </div>

</div>

@endsection