<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">

    <div class="container-fluid">

        <h4 class="mb-0 fw-bold">
            School Management System
        </h4>

        <div class="d-flex align-items-center">

            <input type="text"
                   class="form-control me-3"
                   placeholder="Search..."
                   style="width:250px;">

            <button class="btn btn-light me-3">
                <i class="bi bi-bell"></i>
            </button>

            <div class="fw-bold">
                {{ auth()->user()->name }}
            </div>

        </div>

    </div>

</nav>