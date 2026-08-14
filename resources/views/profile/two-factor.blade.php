@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow-sm">

                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-shield-lock me-2"></i>
                        2FA Security
                    </h4>
                </div>

                <div class="card-body">

                    {{-- Success Message --}}
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Error Message --}}
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif


                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <div>
                            <h5 class="mb-1">
                                Multi-Factor Authentication
                            </h5>

                            <p class="text-muted mb-0">
                                Add an extra layer of security to your account.
                            </p>
                        </div>

                        @if($enabled)

                            <span class="badge bg-success fs-6">
                                Enabled
                            </span>

                        @else

                            <span class="badge bg-secondary fs-6">
                                Disabled
                            </span>

                        @endif

                    </div>


                    @if(!$enabled)

                        <div class="alert alert-warning">

                            <i class="bi bi-exclamation-triangle me-2"></i>

                            Two-factor authentication is currently disabled
                            on your account.

                        </div>


                        <a href="{{ route('profile.2fa.setup') }}"
                           class="btn btn-primary">

                            <i class="bi bi-shield-plus me-2"></i>

                            Enable 2FA

                        </a>

                    @else

                        <div class="alert alert-success">

                            <i class="bi bi-shield-check me-2"></i>

                            Your account is protected with two-factor
                            authentication.

                        </div>


                        <form method="POST"
                              action="{{ route('profile.2fa.disable') }}">

                            @csrf

                            <button type="submit"
                                    class="btn btn-danger"
                                    onclick="return confirm('Are you sure you want to disable 2FA?')">

                                <i class="bi bi-shield-x me-2"></i>

                                Disable 2FA

                            </button>

                        </form>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection