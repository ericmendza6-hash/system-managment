@extends('admin.layouts.app')

@section('content')

<div class="container">

    <div class="card shadow border-0 rounded-4">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                <i class="bi bi-book"></i> Add Subject
            </h4>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('subjects.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Subject Code</label>

                    <input
                        type="text"
                        name="subject_code"
                        class="form-control"
                        placeholder="Example: MAT101"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Subject Name</label>

                    <input
                        type="text"
                        name="subject_name"
                        class="form-control"
                        placeholder="Example: Mathematics"
                        required>
                </div>

                <button class="btn btn-success">
                    <i class="bi bi-check-circle"></i>
                    Save Subject
                </button>

                <a href="{{ route('subjects.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</div>

@endsection