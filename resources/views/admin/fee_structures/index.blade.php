@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Fee Structures</h2>
        <p class="text-muted">Manage fee structures for all classes</p>
    </div>

    <a href="{{ route('fee-structures.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Fee Structure
    </a>

</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card shadow border-0 rounded-4">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">

                    <tr>
                        <th>#</th>
                        <th>Class</th>
                        <th>Term</th>
                        <th>Year</th>
                        <th>Total Fee</th>
                        <th width="180">Actions</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($feeStructures as $fee)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $fee->schoolClass->class_name }}</td>

                        <td>{{ $fee->term }}</td>

                        <td>{{ $fee->year }}</td>

                        <td>
                            <strong>
                                KSh {{ number_format($fee->total_fee,2) }}
                            </strong>
                        </td>

                        <td>

                            <a href="{{ route('fee-structures.edit',$fee->id) }}"
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('fee-structures.destroy',$fee->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this fee structure?')">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center">
                            No fee structures found.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection