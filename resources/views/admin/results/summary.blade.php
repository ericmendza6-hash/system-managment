@extends('layouts.admin')

@section('content')

<div class="container">

    <h3 class="mb-4">

        {{ $exam->name }} -
        {{ $class->name }}

    </h3>

    <table class="table table-bordered">

        <thead>

            <tr>

                <th>#</th>

                <th>Admission</th>

                <th>Student</th>

                <th>Total</th>

                <th>Average</th>

            </tr>

        </thead>

        <tbody>

            @foreach($results as $key => $result)

            <tr>

                <td>{{ $key+1 }}</td>

                <td>{{ $result['student']->admission_number }}</td>

                <td>

                    {{ $result['student']->first_name }}
                    {{ $result['student']->last_name }}

                </td>

                <td>{{ $result['total'] }}</td>

                <td>{{ $result['average'] }}</td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection