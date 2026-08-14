@extends('admin.layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">
        Permissions for {{ $role->name }}
    </h2>

    <form method="POST"
          action="{{ route('roles.permissions.update', $role) }}">

        @csrf
        @method('PUT')

        <div class="card">

            <div class="card-header">
                <strong>Select Permissions</strong>
            </div>

            <div class="card-body">

                @forelse($permissions as $permission)

                    <div class="form-check mb-3">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="permissions[]"
                            value="{{ $permission->id }}"
                            id="permission{{ $permission->id }}"
                            {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}
                        >

                        <label
                            class="form-check-label"
                            for="permission{{ $permission->id }}"
                        >

                            <strong>
                                {{ $permission->name }}
                            </strong>

                            @if($permission->description)
                                <span class="text-muted">
                                    — {{ $permission->description }}
                                </span>
                            @endif

                        </label>

                    </div>

                @empty

                    <div class="alert alert-warning">
                        No permissions have been created yet.
                    </div>

                @endforelse

            </div>

            <div class="card-footer">

                <button type="submit" class="btn btn-primary">
                    Save Permissions
                </button>

                <a href="{{ route('roles.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </div>

        </div>

    </form>

</div>

@endsection