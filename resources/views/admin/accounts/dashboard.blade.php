@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">
                Accounts Dashboard
            </h2>

            <p class="text-muted mb-0">
                Welcome, {{ auth()->user()->name }}
            </p>
        </div>

    </div>


    {{-- STAT CARDS --}}
    <div class="row g-4 mb-4">

        {{-- STUDENTS --}}
        <div class="col-md-4">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <h6 class="text-muted">
                        Total Students
                    </h6>

                    <h2 class="fw-bold mb-0">
                        {{ $students }}
                    </h2>

                </div>

            </div>

        </div>


        {{-- TEACHERS --}}
        <div class="col-md-4">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <h6 class="text-muted">
                        Total Teachers
                    </h6>

                    <h2 class="fw-bold mb-0">
                        {{ $teachers }}
                    </h2>

                </div>

            </div>

        </div>


        {{-- FEES --}}
        <div class="col-md-4">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <h6 class="text-muted">
                        Total Fees Collected
                    </h6>

                    <h2 class="fw-bold mb-0">
                        KES {{ number_format($totalFeesCollected, 2) }}
                    </h2>

                </div>

            </div>

        </div>

    </div>


    {{-- ATTENDANCE --}}
    <div class="row g-4 mb-4">

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Present Today
                    </h6>

                    <h3 class="fw-bold text-success">
                        {{ $todayPresent }}
                    </h3>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Absent Today
                    </h6>

                    <h3 class="fw-bold text-danger">
                        {{ $todayAbsent }}
                    </h3>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Late Today
                    </h6>

                    <h3 class="fw-bold text-warning">
                        {{ $todayLate }}
                    </h3>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Attendance
                    </h6>

                    <h3 class="fw-bold">
                        {{ $attendancePercentage }}%
                    </h3>

                </div>

            </div>

        </div>

    </div>


    {{-- RECENT PAYMENTS --}}
    <div class="card shadow-sm border-0 mt-4">

        <div class="card-header bg-white">

            <h5 class="mb-0 fw-bold">
                Recent Fee Payments
            </h5>

        </div>


        <div class="card-body">

            @if($recentPayments->count())

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>

                            <tr>

                                <th>
                                    Student
                                </th>

                                <th>
                                    Amount
                                </th>

                                <th>
                                    Date
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($recentPayments as $payment)

                                <tr>

                                    <td>
                                        {{ $payment->student->name ?? 'Unknown Student' }}
                                    </td>


                                    <td>
                                        KES
                                        {{ number_format($payment->amount_paid, 2) }}
                                    </td>


                                    <td>
                                        {{ $payment->payment_date }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <p class="text-muted mb-0">
                    No fee payments recorded yet.
                </p>

            @endif

        </div>

    </div>


    {{-- RECENT STUDENTS --}}
    <div class="card shadow-sm border-0 mt-4">

        <div class="card-header bg-white">

            <h5 class="mb-0 fw-bold">
                Recent Students
            </h5>

        </div>


        <div class="card-body">

            @if($recentStudents->count())

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>

                            <tr>

                                <th>
                                    Student
                                </th>

                                <th>
                                    Created
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($recentStudents as $student)

                                <tr>

                                    <td>
                                        {{ $student->name }}
                                    </td>

                                    <td>
                                        {{ $student->created_at }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <p class="text-muted mb-0">
                    No students found.
                </p>

            @endif

        </div>

    </div>

</div>

@endsection