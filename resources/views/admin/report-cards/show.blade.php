@extends('admin.layouts.app')

@section('content')

<style>

@page{
    size:A4;
    margin:10mm;
}

body{
    background:#f3f4f6;
}

.report-card{
    width:210mm;
    min-height:297mm;
    margin:auto;
    background:#fff;
    padding:25px;
    box-shadow:0 0 10px rgba(0,0,0,.15);
}

.school-header{
    text-align:center;
    border-bottom:2px solid #000;
    margin-bottom:20px;
    padding-bottom:10px;
}

.school-header h2{
    margin:0;
    font-weight:bold;
}

.school-header h5{
    margin:5px 0;
}

.info-table{
    width:100%;
    margin-bottom:20px;
}

.info-table td{
    padding:6px;
}

.marks-table{
    width:100%;
    border-collapse:collapse;
}

.marks-table th,
.marks-table td{
    border:1px solid #000;
    padding:8px;
    text-align:center;
}

.marks-table th{
    background:#0d6efd;
    color:white;
}

.footer{
    margin-top:40px;
}

.signature{
    margin-top:60px;
}

@media print{

.sidebar,
.navbar,
.btn,
footer{
    display:none !important;
}

body{
    background:white;
}

.report-card{
    width:100%;
    margin:0;
    padding:10px;
    box-shadow:none;
}

}

</style>

<div class="container">

<div class="text-end mb-3">

<button onclick="window.print()" class="btn btn-success">
Print Report Card
</button>

</div>

<div class="report-card">

<div class="school-header">

<h2>ABC PRIMARY SCHOOL</h2>

<h5>STUDENT REPORT CARD</h5>

</div>

<table class="info-table">

<tr>

<td><strong>Student</strong></td>

<td>{{ $student->first_name }} {{ $student->last_name }}</td>

<td><strong>Admission No</strong></td>

<td>{{ $student->admission_no }}</td>

</tr>

<tr>

<td><strong>Class</strong></td>

<td>{{ $student->schoolClass->class_name ?? '-' }}</td>

<td><strong>Assessment</strong></td>

<td>{{ $exam->assessment_name }}</td>

</tr>

<tr>

<td><strong>Term</strong></td>

<td>{{ $exam->term }}</td>

<td><strong>Year</strong></td>

<td>{{ $exam->academic_year }}</td>

</tr>

</table>

<table class="marks-table">

<thead>

<tr>

<th>Subject</th>

<th>Marks</th>

<th>Grade</th>

</tr>

</thead>

<tbody>

@foreach($results as $result)

<tr>

<td style="text-align:left">

{{ $result->subject->subject_name }}

</td>

<td>

{{ $result->marks }}

</td>

<td>

@if($result->marks>=80)
A
@elseif($result->marks>=75)
A-
@elseif($result->marks>=70)
B+
@elseif($result->marks>=65)
B
@elseif($result->marks>=60)
B-
@elseif($result->marks>=55)
C+
@elseif($result->marks>=50)
C
@elseif($result->marks>=45)
C-
@elseif($result->marks>=40)
D+
@else
E
@endif

</td>

</tr>

@endforeach

<tr>

<th>Total</th>

<th>{{ $total }}</th>

<th></th>

</tr>

<tr>

<th>Average</th>

<th>{{ number_format($average,2) }}</th>

<th></th>

</tr>

</tbody>

</table>

<div class="row footer">

<div class="col-md-6">

<h6>Teacher's Comment</h6>

<p>

Excellent performance. Keep working hard.

</p>

</div>

<div class="col-md-6">

<h6>Head Teacher's Comment</h6>

<p>

Keep up the good work.

</p>

</div>

</div>

<div class="row signature">

<div class="col-md-6 text-center">

_________________________

<br>

Class Teacher

</div>

<div class="col-md-6 text-center">

_________________________

<br>

Head Teacher

</div>

</div>

</div>

</div>

@endsection