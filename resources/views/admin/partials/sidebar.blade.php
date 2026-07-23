<div class="sidebar bg-dark text-white position-fixed"
     style="width:260px; height:100vh; overflow-y:auto;">

    <div class="text-center py-4 border-bottom">
        <h3 class="fw-bold">
            🎓 School ERP
        </h3>
        <small>Admin Panel</small>
    </div>

    <ul class="nav flex-column mt-3">

        <li class="nav-item">
            <a href="/admin"
               class="nav-link text-white {{ request()->is('admin') ? 'active bg-primary rounded mx-2' : '' }}">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('students.index') }}"
               class="nav-link text-white {{ request()->is('students*') ? 'active bg-primary rounded mx-2' : '' }}">
                <i class="bi bi-people-fill"></i>
                Students
            </a>
        </li>

<li class="nav-item">
    <a href="{{ route('teachers.index') }}"
       class="nav-link text-white {{ request()->is('teachers*') ? 'active bg-primary rounded mx-2' : '' }}">
        <i class="bi bi-person-workspace"></i>
        Teachers
    </a>
</li>
        </li>

        <li class="nav-item">
            <a href="{{ route('classes.index') }}"
               class="nav-link text-white {{ request()->is('classes*') ? 'active bg-primary rounded mx-2' : '' }}">
                <i class="bi bi-building"></i>
                Classes
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('subjects.index') }}"
   class="nav-link text-white {{ request()->is('subjects*') ? 'active bg-primary rounded mx-2' : '' }}">
    <i class="bi bi-book-half"></i>
    Subjects
</a>

        </li>
        <li class="nav-item">
    <a href="{{ route('subject-assignments.index') }}"
       class="nav-link text-white {{ request()->is('subject-assignments*') ? 'active bg-primary rounded mx-2' : '' }}">
        <i class="bi bi-diagram-3"></i>
        Subject Assignment
    </a>
</li>
<li class="nav-item">
    <a href="#" class="nav-link text-white">
        <i class="bi bi-calendar3"></i>
        Timetable
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('attendance.index') }}"
       class="nav-link text-white {{ request()->is('attendance*') ? 'active bg-primary rounded mx-2' : '' }}">
        <i class="bi bi-calendar-check"></i>
        Attendance
    </a>
</li>

<li class="nav-item">

    <a class="nav-link text-white"
       data-bs-toggle="collapse"
       href="#examMenu"
       role="button"
       aria-expanded="true">

        <i class="bi bi-clipboard-check"></i>
        Exams
        <i class="bi bi-chevron-down float-end"></i>

    </a>

    <div class="collapse show" id="examMenu">

        <ul class="nav flex-column ms-3">

            <li class="nav-item">
                <a href="{{ url('/exams') }}"
                   class="nav-link text-white">
                    <i class="bi bi-list-check"></i>
                    Assessment Setup
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('exam-results.index') }}"
                   class="nav-link text-white">
                    <i class="bi bi-pencil-square"></i>
                    Marks Entry
                </a>
            </li>

            <li class="nav-item">
    <a href="{{ route('mark-sheets.index') }}"
       class="nav-link text-white {{ request()->is('mark-sheets*') ? 'active bg-primary rounded mx-2' : '' }}">
        <i class="bi bi-table"></i>
        Mark Sheets
    </a>
</li>

            <li class="nav-item">
                <a href="#"
                   class="nav-link text-white">
                    <i class="bi bi-graph-up"></i>
                    Results
                </a>
            </li>

            <li class="nav-item">
                <a href="#"
                   class="nav-link text-white">
                    <i class="bi bi-award"></i>
                    Report Cards
                </a>
            </li>

        </ul>

    </div>

</li>


<li class="nav-item">

    <a class="nav-link text-white"
       data-bs-toggle="collapse"
       href="#feesMenu"
       role="button"
       aria-expanded="true">

        <i class="bi bi-cash-stack"></i>
        Fees
        <i class="bi bi-chevron-down float-end"></i>

    </a>

    <div class="collapse show" id="feesMenu">

        <ul class="nav flex-column ms-3">

            <li class="nav-item">
                <a href="{{ route('fees.index') }}"
                   class="nav-link text-white {{ request()->is('fees*') ? 'active bg-primary rounded mx-2' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    Fee Payments
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('fee-structures.index') }}"
                   class="nav-link text-white {{ request()->is('fee-structures*') ? 'active bg-primary rounded mx-2' : '' }}">
                    <i class="bi bi-table"></i>
                    Fee Structure
                </a>
            </li>

            <li class="nav-item">
    <a href="{{ route('receipts.index') }}"
       class="nav-link text-white {{ request()->is('receipts*') ? 'active bg-primary rounded mx-2' : '' }}">
        <i class="bi bi-receipt"></i>
        Receipts
    </a>
</li>

            
<li class="nav-item">
    <a href="{{ route('fee-statements.index') }}"
       class="nav-link text-white {{ request()->is('fee-statements*') ? 'active bg-primary rounded mx-2' : '' }}">
        <i class="bi bi-file-earmark-text"></i>
        Fee Statements
    </a>
</li>

            <li class="nav-item">
                <a href="#" class="nav-link text-white">
                    <i class="bi bi-exclamation-circle"></i>
                    Defaulters
                </a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link text-white">
                    <i class="bi bi-bar-chart"></i>
                    Finance Reports
                </a>
            </li>

        </ul>

    </div>

</li>

<li class="nav-item">
    <a href="#" class="nav-link text-white">
        <i class="bi bi-bar-chart"></i>
        Reports
    </a>
</li>

        <li class="nav-item">
            <a href="#" class="nav-link text-white">
                <i class="bi bi-gear-fill"></i>
                Settings
            </a>
        </li>

        <hr class="text-secondary">

        <li class="nav-item px-2">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-danger w-100">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </form>
        </li>

    </ul>

</div>