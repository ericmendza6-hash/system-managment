@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <h3 class="mb-4">Student Fee Statement</h3>

    <div class="card mb-4">
        <div class="card-body">

            <h5>{{ $student->first_name }} {{ $student->last_name }}</h5>

            <p>
                <strong>Admission No:</strong>
                {{ $student->admission_no }}
            </p>

            <p>
                <strong>Class:</strong>
                {{ optional($student->schoolClass)->class_name ?? 'N/A' }}
            </p>

        </div>
    </div>

    <div class="card">

        <div class="card-header">
            Payment History
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Receipt No</th>
                        <th>Method</th>
                        <th>Amount Paid</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($payments as $payment)

                    <tr>
                        <td>{{ $payment->payment_date }}</td>
                        <td>{{ $payment->receipt_no }}</td>
                        <td>{{ $payment->payment_method }}</td>
                        <td>KES {{ number_format($payment->amount_paid,2) }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center">
                            No payments found.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

            <hr>

            <h5>Total Fee : KES {{ number_format($totalFee,2) }}</h5>

            <h5>Total Paid : KES {{ number_format($totalPaid,2) }}</h5>

            <h4 class="text-danger">
                Balance : KES {{ number_format($balance,2) }}
            </h4>

            <a href="{{ route('fee-statements.pdf',$student->id) }}"
               class="btn btn-danger mt-3">
                Download PDF
            </a>

        </div>

    </div>

</div>

@endsection