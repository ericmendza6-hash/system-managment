@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">
                Permission Management
            </h4>

            <a href="{{ route('permissions.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle"></i>
                Add Permission
            </a>

        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="row mb-3">

                <div class="col-md-6">

                    <input
                        type="text"
                        id="permissionSearch"
                        class="form-control"
                        placeholder="Search permission..."
                    >

                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle"
                       id="permissionsTable">

                    <thead class="table-dark">

                        <tr>

                            <th width="60">#</th>

                            <th>Permission</th>

                            <th>Description</th>

                            <th width="180">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($permissions as $permission)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $permission->name }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $permission->description ?? 'No description' }}
                                </td>

                                <td>

                                    <a
                                        href="{{ route('permissions.edit', $permission->id) }}"
                                        class="btn btn-sm btn-warning"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('permissions.destroy', $permission->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this permission?');"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-danger"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center">

                                    <div class="py-4">

                                        <h5>No permissions found</h5>

                                        <p class="text-muted">
                                            Create your first permission.
                                        </p>

                                        <a
                                            href="{{ route('permissions.create') }}"
                                            class="btn btn-primary"
                                        >
                                            Add Permission
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>

document.getElementById('permissionSearch').addEventListener('keyup', function () {

    let search = this.value.toLowerCase();

    let rows = document.querySelectorAll('#permissionsTable tbody tr');

    rows.forEach(function (row) {

        let text = row.innerText.toLowerCase();

        row.style.display = text.includes(search) ? '' : 'none';

    });

});

</script>

@endsection