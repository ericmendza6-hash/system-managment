@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="row mb-4">

        <div class="col-md-12">

            <h2 class="fw-bold">
                <i class="bi bi-plus-circle"></i>
                Create Assessment
            </h2>

            <p class="text-muted">
                Create a new assessment for the whole school.
            </p>

        </div>

    </div>

    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">
                Assessment Details
            </h5>

        </div>

        <div class="card-body">

            <form action="{{ route('exams.store') }}" method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            Assessment Name
                        </label>

                        <select name="assessment_name" class="form-select" required>

                            <option value="">Select Assessment</option>

                            <option>CAT 1</option>
                            <option>CAT 2</option>
                            <option>Mid-Term</option>
                            <option>End-Term</option>
                            <option>Project</option>
                            <option>Practical</option>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            Academic Year
                        </label>

                        <input type="text"
                               name="academic_year"
                               class="form-control"
                               value="{{ date('Y') }}"
                               required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            Term
                        </label>

                        <select name="term"
                                class="form-select"
                                required>

                            <option value="">Select Term</option>

                            <option>Term 1</option>

                            <option>Term 2</option>

                            <option>Term 3</option>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            Status
                        </label>

                        <select name="status"
                                class="form-select">

                            <option value="Open">
                                Open
                            </option>

                            <option value="Closed">
                                Closed
                            </option>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            Start Date
                        </label>

                        <input type="date"
                               name="start_date"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            End Date
                        </label>

                        <input type="date"
                               name="end_date"
                               class="form-control"
                               required>

                    </div>

                </div>

                <hr>

                <div class="text-end">

                    <a href="{{ route('exams.index') }}"
                       class="btn btn-secondary">

                        Cancel

                    </a>

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="bi bi-save"></i>

                        Save Assessment

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection