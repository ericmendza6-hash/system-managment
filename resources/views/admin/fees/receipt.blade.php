@extends('admin.layouts.app')

@section('content')

<div class="container my-5">

<div class="card shadow-lg border-0">

<div class="card-body p-5">

<div class="row">

<div class="col-md-2 text-center">

<img src="{{ asset('images/logo.png') }}"
width="100"
onerror="this.style.display='none'">

</div>

<div class="col-md-10 text-center">

<h2 class="fw-bold text-primary mb-1">
SCHOOL ERP DEMO SCHOOL
</h2>

<p class="mb-0">
P.O Box 123-00100 Nairobi, Kenya
</p>

<p class="mb-0">
Tel: +254 700 000000
</p>

<p>
Email: info@schoolerp.ac.ke
</p>

<h4 class="mt-3 fw-bold text-success">
OFFICIAL SCHOOL FEE RECEIPT
</h4>

</div>

</div>

<hr>

<div class="row mt-4">

<div class="col-md-6">

<table class="table table-borderless">

<tr>
<th width="45%">Receipt No</th>
<td>{{ $payment->receipt_no }}</td>
</tr>

<tr>
<th>Receipt Date</th>
<td>{{ $payment->payment_date }}</td>
</tr>

<tr>
<th>Academic Year</th>
<td>{{ date('Y') }}</td>
</tr>

<tr>
<th>Term</th>
<td>Term 1</td>
</tr>

<tr>
<th>Payment Method</th>
<td>{{ $payment->payment_method }}</td>
</tr>

<tr>
<th>Receipt Status</th>

<td>

@if($payment->balance<=0)

<span class="badge bg-success">
FULLY PAID
</span>

@else

<span class="badge bg-warning text-dark">
PART PAYMENT
</span>

@endif

</td>

</tr>

</table>

</div>

<div class="col-md-6">

<table class="table table-borderless">

<tr>
<th width="45%">Admission No</th>
<td>{{ optional($payment->student)->admission_no }}</td>
</tr>

<tr>
<th>Student Name</th>
<td>

{{ optional($payment->student)->first_name }}
{{ optional($payment->student)->last_name }}

</td>

</tr>

<tr>
<th>Class</th>
<td>

{{ optional($payment->student)->class ?? 'Not Assigned' }}

</td>

</tr>

<tr>
<th>Remarks</th>

<td>

{{ $payment->remarks ?? 'None' }}

</td>

</tr>

</table>

</div>

</div>

<hr>

<h5 class="fw-bold mb-3">

Fee Payment Summary

</h5>

<table class="table table-bordered">

<thead class="table-primary">

<tr>

<th>Description</th>

<th width="30%" class="text-end">

Amount (KES)

</th>

</tr>

</thead>

<tbody>

<tr>

<td>Total School Fees</td>

<td class="text-end">

{{ number_format($payment->total_fee,2) }}

</td>

</tr>

<tr>

<td>Amount Paid</td>

<td class="text-end text-success">

<strong>

{{ number_format($payment->amount_paid,2) }}

</strong>

</td>

</tr>

<tr>

<td>Outstanding Balance</td>

<td class="text-end text-danger">

<strong>

{{ number_format($payment->balance,2) }}

</strong>

</td>

</tr>

</tbody>

</table>
<div class="row mt-5">

    <div class="col-md-8">

        <div class="border rounded p-4">

            <h5 class="fw-bold text-primary">
                School Motto
            </h5>

            <p class="mb-2">
                <strong>"Knowledge • Discipline • Excellence"</strong>
            </p>

            <p class="mb-0">
                Thank you for your payment. Please keep this receipt safely as proof of payment.
            </p>

        </div>

    </div>

    <div class="col-md-4 text-center">

        <div style="border:2px dashed #999;height:130px;padding-top:45px;border-radius:10px;">

            SCHOOL STAMP

        </div>

    </div>

</div>

<div class="row mt-5">

    <div class="col-md-4 text-center">

        <div style="height:60px;"></div>

        __________________________

        <br>

        Parent / Student Signature

    </div>

    <div class="col-md-4 text-center">

        <div style="height:60px;"></div>

        __________________________

        <br>

        Bursar / Cashier

    </div>

    <div class="col-md-4 text-center">

        <div style="height:60px;"></div>

        __________________________

        <br>

        Principal

    </div>

</div>

<hr class="mt-5">

<div class="row">

    <div class="col-md-6">

        <small class="text-muted">

            Receipt Verification No.

            <br>

            <strong>

                VERIFY-{{ $payment->id }}-{{ date('Y') }}

            </strong>

        </small>

    </div>

    <div class="col-md-6 text-end">

        <small class="text-muted">

            Generated on

            {{ now()->format('d M Y H:i') }}

        </small>

    </div>

</div>

<div class="text-center mt-4">

    <button onclick="window.print()" class="btn btn-primary">

        <i class="bi bi-printer"></i>

        Print Receipt

    </button>

    <a href="{{ route('receipts.index') }}" class="btn btn-success">

        <i class="bi bi-arrow-left"></i>

        Back to Receipts

    </a>

</div>

<hr>

<div class="text-center">

    <small class="text-muted">

        This is an official computer-generated receipt.

        <br>

        Any alteration renders this receipt invalid.

        <br><br>

        © {{ date('Y') }} SCHOOL ERP DEMO SCHOOL. All Rights Reserved.

    </small>

</div>

</div>

</div>

</div>

<style>

body{
    background:#f5f7fb;
}

.card{
    border-radius:18px;
}

.table th{
    background:#0d6efd;
    color:#fff;
}

.table td,
.table th{
    vertical-align:middle;
}

@media print{

    body{
        background:#fff;
    }

    .btn{
        display:none !important;
    }

    .card{
        box-shadow:none !important;
        border:none !important;
    }

    @page{
        size:A4;
        margin:12mm;
    }

}

</style>

@endsection