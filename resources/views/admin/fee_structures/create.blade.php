@extends('admin.layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-primary text-white">
        <h4>Add Fee Structure</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('fee-structures.store') }}" method="POST">

            @csrf

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label>Class</label>

                    <select name="class_id" class="form-select" required>

                        <option value="">Select Class</option>

                        @foreach($classes as $class)

                            <option value="{{ $class->id }}">
                                {{ $class->class_name }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-4 mb-3">
                    <label>Term</label>

                    <select name="term" class="form-select">

                        <option>Term 1</option>
                        <option>Term 2</option>
                        <option>Term 3</option>

                    </select>

                </div>

                <div class="col-md-4 mb-3">
                    <label>Year</label>

                    <input type="number"
                           name="year"
                           class="form-control"
                           value="{{ date('Y') }}"
                           required>

                </div>

                <div class="col-md-4 mb-3">
                    <label>Tuition Fee</label>
                    <input type="number" name="tuition_fee" class="form-control" value="0">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Exam Fee</label>
                    <input type="number" name="exam_fee" class="form-control" value="0">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Activity Fee</label>
                    <input type="number" name="activity_fee" class="form-control" value="0">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Library Fee</label>
                    <input type="number" name="library_fee" class="form-control" value="0">
                </div>

                <div class="col-md-4 mb-3">
                    <label>ICT Fee</label>
                    <input type="number" name="ict_fee" class="form-control" value="0">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Transport Fee</label>
                    <input type="number" name="transport_fee" class="form-control" value="0">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Boarding Fee</label>
                    <input type="number" name="boarding_fee" class="form-control" value="0">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Other Fee</label>
                    <input type="number" name="other_fee" class="form-control" value="0">
                </div>

            </div>

            <button class="btn btn-success">
                Save Fee Structure
            </button>

            <a href="{{ route('fee-structures.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection