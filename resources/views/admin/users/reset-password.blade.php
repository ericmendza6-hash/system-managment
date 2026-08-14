@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">
                        Reset User Password
                    </h4>

                </div>

                <div class="card-body">

                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <div class="mb-4">

                        <strong>Name:</strong>
                        {{ $user->name }}

                        <br>

                        <strong>Username:</strong>
                        {{ $user->username }}

                        <br>

                        <strong>Role:</strong>
                        {{ ucfirst(str_replace('_',' ',$user->role)) }}

                    </div>

                    <form action="{{ route('users.save-reset-password',$user) }}" method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">

                                New Temporary Password

                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Confirm Password

                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="{{ route('users.index') }}"
                               class="btn btn-secondary">

                                Back

                            </a>

                            <button type="submit"
                                    class="btn btn-primary">

                                Reset Password

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection