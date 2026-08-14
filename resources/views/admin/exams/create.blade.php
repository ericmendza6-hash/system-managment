@extends('admin.layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h4>Create Assessment</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('exams.store') }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">
                        Assessment Name
                    </label>

                    <input type="text"
                           name="assessment_name"
                           class="form-control"
                           placeholder="CAT 1"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Academic Year
                    </label>

                    <input type="text"
                           name="academic_year"
                           class="form-control"
                           placeholder="2026"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Term
                    </label>

                    <select name="term"
                            class="form-control"
                            required>

                        <option value="">Select Term</option>

                        <option value="Term 1">Term 1</option>

                        <option value="Term 2">Term 2</option>

                        <option value="Term 3">Term 3</option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Start Date
                    </label>

                    <input type="date"
                           name="start_date"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        End Date
                    </label>

                    <input type="date"
                           name="end_date"
                           class="form-control"
                           required>

                </div>

                <button class="btn btn-success">

                    Save Assessment

                </button>

            </form>

        </div>

    </div>

</div>

@endsection