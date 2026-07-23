@extends('admin.layouts.app')

@section('content')

<div class="container">
    <h2 class="mb-4">Fee Receipts</h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Receipt No</th>
                <th>Student</th>
                <th>Admission No</th>
                <th>Amount Paid</th>
                <th>Payment Date</th>
                <th>Method</th>
                <th>Receipt</th>
            </tr>
        </thead>

        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $payment->receipt_no }}</td>
                    <td>{{ optional($payment->student)->first_name }} {{ optional($payment->student)->last_name }}</td>
                    <td>{{ optional($payment->student)->admission_no }}</td>
                    <td>KES {{ number_format($payment->amount_paid,2) }}</td>
                    <td>{{ $payment->payment_date }}</td>
                    <td>{{ $payment->payment_method }}</td>
                    <td>
                        <a href="{{ route('fees.receipt',$payment->id) }}" class="btn btn-primary btn-sm">
                            View Receipt
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">
                        No receipts found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection