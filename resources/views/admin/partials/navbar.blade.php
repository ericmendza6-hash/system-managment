<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">

    <div class="container-fluid">

        <!-- Left: System Name -->
        <h4 class="mb-0 fw-bold">
            School Management System
        </h4>

        <!-- Right: Search, Notifications, User -->
        <div class="d-flex align-items-center">

            <!-- Search -->
            <input
                type="text"
                class="form-control me-3"
                placeholder="Search..."
                style="width:250px;"
            >

            <!-- Notifications -->
            <button
                type="button"
                class="btn btn-light me-3"
            >
                <i class="bi bi-bell"></i>
            </button>

            <!-- Logged-in User Dropdown -->
            <div class="dropdown">

                <button
                    class="btn btn-light d-flex align-items-center gap-2 dropdown-toggle"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >

                    <!-- User Avatar -->
                    <div
                        class="rounded-circle bg-primary text-white
                               d-flex align-items-center justify-content-center"
                        style="width:40px; height:40px;"
                    >
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <!-- User Name + Role -->
                    <div class="text-start">

                        <div class="fw-bold">
                            {{ auth()->user()->name }}
                        </div>

                        <small class="text-muted">
                            {{ ucfirst(auth()->user()->role) }}
                        </small>

                    </div>

                </button>

                <!-- Dropdown Menu -->
                <ul class="dropdown-menu dropdown-menu-end shadow">

                    <!-- Profile -->
                    <li>
                        <a
                            class="dropdown-item"
                            href="{{ route('profile.edit') }}"
                        >
                            <i class="bi bi-person me-2"></i>
                            Profile
                        </a>
                    </li>

                    <!-- 2FA Security -->
                    <li>
                        <a
                            class="dropdown-item"
                            href="{{ url('/profile/2fa') }}"
                        >
                            <i class="bi bi-shield-lock me-2"></i>
                            2FA Security
                        </a>
                    </li>

                    <!-- Divider -->
                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <!-- Logout -->
                    <li>
                        <form
                            method="POST"
                            action="{{ route('logout') }}"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="dropdown-item text-danger"
                            >
                                <i class="bi bi-box-arrow-right me-2"></i>
                                Logout
                            </button>

                        </form>
                    </li>

                </ul>

            </div>

        </div>

    </div>

</nav>