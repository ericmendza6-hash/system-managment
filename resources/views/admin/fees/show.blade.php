@extends('admin.layouts.app')

@section('content')

<div class="container">

    <div class="row">

        <!-- Student Details -->
        <div class="col-md-4">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">
                    <h5>Student Information</h5>
                </div>

                <div class="card-body">

                    <p><strong>Admission No:</strong> {{ $student->admission_no }}</p>

                    <p><strong>Name:</strong>
                        {{ $student->first_name }}
                        {{ $student->last_name }}
                    </p>

                    <p><strong>Class:</strong> {{ $student->class }}</p>

                    <hr>

                    <h5>Total Fee:
                        <span class="text-primary">
                            KSh {{ number_format($totalFee,2) }}
                        </span>
                    </h5>

                    <h5>Total Paid:
                        <span class="text-success">
                            KSh {{ number_format($totalPaid,2) }}
                        </span>
                    </h5>

                    <h5>Balance:
                        <span class="text-danger">
                            KSh {{ number_format($balance,2) }}
                        </span>
                    </h5>

                </div>

            </div>

        </div>

        <!-- Payment Form -->
        <div class="col-md-8">

            <div class="card shadow">

                <div class="card-header bg-success text-white">
                    <h5>Record Fee Payment</h5>
                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('fees.store') }}">

                        @csrf

                        <input type="hidden"
                               name="student_id"
                               value="{{ $student->id }}">

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label>Total Fee</label>

                                <input type="number"
                                       name="total_fee"
                                       class="form-control"
                                       value="{{ $totalFee }}"
                                       required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Amount Paid</label>

                                <input type="number"
                                       name="amount_paid"
                                       class="form-control"
                                       required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Payment Method</label>

                                <select name="payment_method"
                                        class="form-select">

                                    <option>Cash</option>
                                    <option>M-Pesa</option>
                                    <option>Bank</option>

                                </select>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Receipt Number</label>

                                       class="form-control">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Payment Date</label>

                                <input type="date"
                                       name="payment_date"
                                       class="form-control"
                                       value="{{ date('Y-m-d') }}">

                            </div>

                            <div class="col-md-12 mb-3">

                                <label>Remarks</label>

                                <textarea name="remarks"
                                          class="form-control"></textarea>

                            </div>

                        </div>

                        <button class="btn btn-success">
                            Save Payment
                        </button>

                        <a href="{{ route('fees.index') }}"
                           class="btn btn-secondary">
                            Back
                        </a>

                    </form>

                </div>

            </div>

            <br>

            <div class="card shadow">

                <div class="card-header bg-dark text-white">
                    <h5>Payment History</h5>
                </div>

                <div class="card-body">

                    <table class="table table-bordered">

                        <thead>

                        <tr>

                            <th>Date</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Receipt</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($payments as $payment)

                            <tr>

                                <td>{{ $payment->payment_date }}</td>

                                <td>
                                    KSh {{ number_format($payment->amount_paid,2) }}
                                </td>

                                <td>{{ $payment->payment_method }}</td>

                                <td>{{ $payment->receipt_no }}</td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center">
                                    No payments recorded.
                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection