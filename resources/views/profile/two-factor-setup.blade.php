@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0 fw-bold">
                        <i class="bi bi-shield-lock me-2"></i>
                        Set Up 2FA Security
                    </h4>
                </div>

                <div class="card-body text-center">

                    <h5 class="fw-bold mb-3">
                        Scan the QR Code
                    </h5>

                    <p class="text-muted">
                        Open Google Authenticator on your phone and scan
                        the QR code below.
                    </p>

                    {{-- QR CODE --}}
                    <div class="my-4">
    <div class="border rounded p-3 d-inline-block bg-white">

        {!! $qrCodeSvg !!}

    </div>
</div>

                    <p class="text-muted">
                        Can't scan the QR code?
                    </p>

                    <div class="alert alert-light border">
                        <strong>Manual setup key:</strong>

                        <div class="mt-2 fw-bold text-primary"
                             style="letter-spacing: 2px;">
                            {{ $secret }}
                        </div>
                    </div>

                    <hr>

                    <h5 class="fw-bold">
                        Enter the 6-digit code
                    </h5>

                    <p class="text-muted">
                        Enter the code currently displayed in
                        Google Authenticator.
                    </p>

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('profile.2fa.enable') }}">

                        @csrf

                        <div class="mb-3">

                            <input
                                type="text"
                                name="code"
                                class="form-control text-center"
                                maxlength="6"
                                inputmode="numeric"
                                autocomplete="one-time-code"
                                placeholder="000000"
                                required
                            >

                            @error('code')
                                <div class="text-danger mt-2">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">

                            <i class="bi bi-shield-check me-2"></i>

                            Verify & Enable 2FA

                        </button>

                    </form>

                    <div class="mt-3">

                        <a href="{{ route('profile.2fa') }}"
                           class="text-decoration-none">

                            Cancel

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection