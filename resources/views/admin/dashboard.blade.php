@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Dashboard</h2>
            <p class="text-muted">Welcome to Maai Mahiu Primary School Management System</p>
        </div>

        <div>
            <h5>{{ now()->format('l, d F Y') }}</h5>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-lg-3 col-md-6">

            <div class="card shadow border-0 bg-primary text-white">

                <div class="card-body">

                    <h6>Total Students</h6>

                    <h2>{{ $students }}</h2>

                    <i class="bi bi-people-fill fs-1 float-end"></i>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card shadow border-0 bg-success text-white">

                <div class="card-body">

                    <h6>Total Teachers</h6>

                    <h2>{{ $teachers }}</h2>

                    <i class="bi bi-person-workspace fs-1 float-end"></i>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card shadow border-0 bg-warning">

                <div class="card-body">

                    <h6>Total Classes</h6>

                    <h2>{{ $classes }}</h2>

                    <i class="bi bi-building fs-1 float-end"></i>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card shadow border-0 bg-danger text-white">

                <div class="card-body">

                    <h6>Fees Collected</h6>

                    <h4>KES {{ number_format($totalFeesCollected,2) }}</h4>

                    <i class="bi bi-cash-stack fs-1 float-end"></i>

                </div>

            </div>

        </div>

    </div>



    <div class="row mt-5">

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    Monthly Fee Collection

                </div>

                <div class="card-body">

                    <canvas id="feesChart" height="110"></canvas>

                </div>

            </div>

        </div>



        <div class="col-lg-4">

            <div class="card shadow">

                <div class="card-header bg-success text-white">

                    Students Per Class

                </div>

                <div class="card-body">

                    <canvas id="pieChart"></canvas>

                </div>

            </div>

        </div>

    </div>



    <div class="row mt-5">

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header bg-dark text-white">

                    Recent Fee Payments

                </div>

                <div class="card-body">

                    <table class="table table-hover">

                        <thead>

                        <tr>

                            <th>Receipt</th>

                            <th>Student</th>

                            <th>Amount</th>

                            <th>Date</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($recentPayments as $payment)

                        <tr>

                            <td>{{ $payment->receipt_no }}</td>

                            <td>

                                {{ optional($payment->student)->first_name }}

                                {{ optional($payment->student)->last_name }}

                            </td>

                            <td>

                                KES {{ number_format($payment->amount_paid,2) }}

                            </td>

                            <td>

                                {{ $payment->payment_date }}

                            </td>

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

                </div>

            </div>

        </div>



        <div class="col-lg-4">

            <div class="card shadow">

                <div class="card-header bg-info text-white">

                    Quick Actions

                </div>

                <div class="card-body d-grid gap-3">

                    <a href="{{ route('students.create') }}" class="btn btn-primary">

                        Add Student

                    </a>

                    <a href="{{ route('teachers.create') }}" class="btn btn-success">

                        Add Teacher

                    </a>

                    <a href="{{ route('classes.create') }}" class="btn btn-warning">

                        Add Class

                    </a>

                    <a href="{{ route('fees.index') }}" class="btn btn-danger">

                        Record Fee Payment

                    </a>

                    <a href="{{ route('fee-statements.index') }}" class="btn btn-dark">

                        Fee Statements

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const feeChart = document.getElementById('feesChart');

new Chart(feeChart, {

    type:'bar',

    data:{

        labels:@json($months),

        datasets:[{

            label:'Fee Collection',

            data:@json($collections),

            borderWidth:1

        }]

    },

    options:{

        responsive:true,

        plugins:{

            legend:{

                display:false

            }

        }

    }

});



const pieChart = document.getElementById('pieChart');

new Chart(pieChart,{

    type:'pie',

    data:{

        labels:@json($classLabels),

        datasets:[{

            data:@json($classStudents)

        }]

    },

    options:{

        responsive:true

    }

});

</script>

@endsection