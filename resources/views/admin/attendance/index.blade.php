@extends('admin.layouts.app')

@section('content')

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button
        type="button"
        class="btn-close"
        data-bs-dismiss="alert">
    </button>

</div>

@endif

<div class="container-fluid">

    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold">
                <i class="bi bi-calendar-check"></i>
                Attendance Management
            </h2>
            <p class="text-muted">
                Select a class to take attendance.
            </p>
        </div>
    </div>

    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                Take Attendance
            </h4>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">
                        Attendance Date
                    </label>

                    <input type="date"
                           class="form-control"
                           value="{{ date('Y-m-d') }}">
                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label fw-bold">
                        Select Class
                    </label>

                    <select id="class_id"
                            class="form-select">

                        <option value="">
                            -- Select Class --
                        </option>

                        @foreach($classes as $class)

                            <option value="{{ $class->id }}">
                                {{ $class->class_name }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-4 mb-3 d-flex align-items-end">

                    <button
                        type="button"
                        class="btn btn-primary w-100"
                        onclick="openAttendance()">

                        <i class="bi bi-search"></i>

                        Open Attendance Register

                    </button>

                </div>

            </div>

        </div>

    </div>

    <div class="row mt-4">

        <div class="col-md-4">

            <div class="card shadow border-0">

                <div class="card-body text-center">

                    <i class="bi bi-check-circle-fill text-success display-4"></i>

                    <h5 class="mt-3">Present</h5>

                    <h2>{{ $present }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow border-0">

                <div class="card-body text-center">

                    <i class="bi bi-x-circle-fill text-danger display-4"></i>

                    <h5 class="mt-3">Absent</h5>

                    <h2>{{ $absent }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow border-0">

                <div class="card-body text-center">

                    <i class="bi bi-clock-history text-warning display-4"></i>

                    <h5 class="mt-3">Permission</h5>

                    <h2>{{ $permission }}</h2>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

function openAttendance(){

    let classId = document.getElementById('class_id').value;

    if(classId == ""){

        alert("Please select a class.");

        return;

    }

    window.location.href="/attendance/class/"+classId;

}

</script>

@endsection