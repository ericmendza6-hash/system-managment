@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">
                Role Management
            </h4>

            <a href="{{ route('roles.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle"></i>
                Add Role
            </a>

        </div>

        <div class="card-body">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Search --}}
            <div class="row mb-3">

                <div class="col-md-6">

                    <input
                        type="text"
                        id="roleSearch"
                        class="form-control"
                        placeholder="Search role..."
                    >

                </div>

            </div>

            {{-- Roles Table --}}
            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle" id="rolesTable">

                    <thead class="table-dark">

                        <tr>

                            <th width="60">#</th>

                            <th>Role Name</th>

                            <th>Description</th>

                            <th width="180">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($roles as $role)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>

                                    <strong>
                                        {{ $role->name }}
                                    </strong>

                                </td>

                                <td>
                                    {{ $role->description ?? 'No description' }}
                                </td>

                                <td>

                                    <a
                                        href="{{ route('roles.edit', $role->id) }}"
                                        class="btn btn-sm btn-warning"
                                    >
                                        Edit
                                    </a>
                                    <a
    href="{{ route('roles.permissions.edit', $role->id) }}"
    class="btn btn-sm btn-primary"
>
    Permissions
</a>

                                    @if(strtolower($role->name) !== 'admin')

                                        <form
                                            action="{{ route('roles.destroy', $role->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this role?');"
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

                                    @else

                                        <button
                                            class="btn btn-sm btn-secondary"
                                            disabled
                                        >
                                            Protected
                                        </button>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center">

                                    <div class="py-4">

                                        <h5>No roles found</h5>

                                        <p class="text-muted">
                                            Create your first role.
                                        </p>

                                        <a
                                            href="{{ route('roles.create') }}"
                                            class="btn btn-primary"
                                        >
                                            Add Role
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


{{-- Search Script --}}
<script>

document.getElementById('roleSearch').addEventListener('keyup', function () {

    let search = this.value.toLowerCase();

    let rows = document.querySelectorAll('#rolesTable tbody tr');

    rows.forEach(function (row) {

        let text = row.innerText.toLowerCase();

        if (text.includes(search)) {

            row.style.display = '';

        } else {

            row.style.display = 'none';

        }

    });

});

</script>

@endsection