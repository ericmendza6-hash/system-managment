<div class="sidebar bg-dark text-white position-fixed"
     style="width:260px; height:100vh; overflow-y:auto;">

    <div class="text-center py-4 border-bottom">
        <h3 class="fw-bold">
            School ERP
        </h3>
        <small>Admin Panel</small>
    </div>

    <ul class="nav flex-column mt-3">

        {{-- DASHBOARD --}}
        @if(auth()->user()->hasPermission('view_dashboard'))
    <li class="nav-item">
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link text-white {{ request()->is('dashboard') ? 'active bg-primary' : '' }}">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>
    </li>
@endif


        {{-- STUDENTS --}}
        @if(auth()->user()->hasPermission('view_students'))
            <li class="nav-item">
                <a href="{{ route('students.index') }}"
                   class="nav-link text-white {{ request()->is('students*') ? 'active bg-primary rounded mx-2' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    Students
                </a>
            </li>
        @endif


        {{-- TEACHERS --}}
        @if(auth()->user()->hasPermission('view_teachers'))
            <li class="nav-item">
                <a href="{{ route('teachers.index') }}"
                   class="nav-link text-white {{ request()->is('teachers*') ? 'active bg-primary rounded mx-2' : '' }}">
                    <i class="bi bi-person-workspace"></i>
                    Teachers
                </a>
            </li>
        @endif


        {{-- CLASSES --}}
        @if(auth()->user()->hasPermission('manage_classes'))
            <li class="nav-item">
                <a href="{{ route('classes.index') }}"
                   class="nav-link text-white {{ request()->is('classes*') ? 'active bg-primary rounded mx-2' : '' }}">
                    <i class="bi bi-building"></i>
                    Classes
                </a>
            </li>
        @endif


        {{-- SUBJECTS --}}
        @if(auth()->user()->hasPermission('manage_subjects'))
            <li class="nav-item">
                <a href="{{ route('subjects.index') }}"
                   class="nav-link text-white {{ request()->is('subjects*') ? 'active bg-primary rounded mx-2' : '' }}">
                    <i class="bi bi-book-half"></i>
                    Subjects
                </a>
            </li>
        @endif


        {{-- SUBJECT ASSIGNMENT --}}
        @if(auth()->user()->hasPermission('assign_subjects'))
            <li class="nav-item">
                <a href="{{ route('subject-assignments.index') }}"
                   class="nav-link text-white {{ request()->is('subject-assignments*') ? 'active bg-primary rounded mx-2' : '' }}">
                    <i class="bi bi-diagram-3"></i>
                    Subject Assignment
                </a>
            </li>
        @endif


        {{-- TIMETABLE --}}
        <li class="nav-item">
            <a href="#" class="nav-link text-white">
                <i class="bi bi-calendar3"></i>
                Timetable
            </a>
        </li>


        {{-- ATTENDANCE --}}
        @if(auth()->user()->hasPermission('view_attendance') ||
            auth()->user()->hasPermission('manage_attendance'))

            <li class="nav-item">
                <a href="{{ route('attendance.index') }}"
                   class="nav-link text-white {{ request()->is('attendance*') ? 'active bg-primary rounded mx-2' : '' }}">
                    <i class="bi bi-calendar-check"></i>
                    Attendance
                </a>
            </li>

        @endif


        {{-- EXAMS --}}
        @if(
            auth()->user()->hasPermission('manage_exams') ||
            auth()->user()->hasPermission('enter_marks') ||
            auth()->user()->hasPermission('view_marks') ||
            auth()->user()->hasPermission('view_mark_sheets') ||
            auth()->user()->hasPermission('manage_report_cards')
        )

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


                        {{-- ASSESSMENT SETUP --}}
                        @if(auth()->user()->hasPermission('manage_exams'))
                            <li class="nav-item">
                                <a href="{{ url('/exams') }}"
                                   class="nav-link text-white">
                                    <i class="bi bi-list-check"></i>
                                    Assessment Setup
                                </a>
                            </li>
                        @endif


                        {{-- SMART MARKS --}}
                        @if(auth()->user()->hasPermission('enter_marks'))
                            <li class="nav-item">
                                <a href="{{ route('smart-marks.index') }}"
                                   class="nav-link text-white {{ request()->is('smart-marks*') ? 'active bg-primary rounded mx-2' : '' }}">
                                    <i class="bi bi-pencil-square"></i>
                                    Smart Marks Entry
                                </a>
                            </li>
                        @endif


                        {{-- MARK SHEETS --}}
                        @if(auth()->user()->hasPermission('view_mark_sheets'))
                            <li class="nav-item">
                                <a href="{{ route('mark-sheets.index') }}"
                                   class="nav-link text-white {{ request()->is('mark-sheets*') ? 'active bg-primary rounded mx-2' : '' }}">
                                    <i class="bi bi-table"></i>
                                    Mark Sheets
                                </a>
                            </li>
                        @endif


                        {{-- REPORT CARDS --}}
                        @if(auth()->user()->hasPermission('manage_report_cards'))
                            <li class="nav-item">
                                <a href="{{ route('report-cards.index') }}"
                                   class="nav-link text-white {{ request()->is('report-cards*') ? 'active bg-primary rounded mx-2' : '' }}">
                                    <i class="bi bi-file-earmark-text"></i>
                                    Report Cards
                                </a>
                            </li>
                        @endif

                    </ul>

                </div>

            </li>

        @endif


        {{-- FEES --}}
        @if(
            auth()->user()->hasPermission('view_fees') ||
            auth()->user()->hasPermission('manage_fees') ||
            auth()->user()->hasPermission('manage_fee_structures')
        )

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


                        {{-- FEE PAYMENTS --}}
                        @if(auth()->user()->hasPermission('manage_fees'))
                            <li class="nav-item">
                                <a href="{{ route('fees.index') }}"
                                   class="nav-link text-white {{ request()->is('fees*') ? 'active bg-primary rounded mx-2' : '' }}">
                                    <i class="bi bi-wallet2"></i>
                                    Fee Payments
                                </a>
                            </li>
                        @endif


                        {{-- FEE STRUCTURE --}}
                        @if(auth()->user()->hasPermission('manage_fee_structures'))
                            <li class="nav-item">
                                <a href="{{ route('fee-structures.index') }}"
                                   class="nav-link text-white {{ request()->is('fee-structures*') ? 'active bg-primary rounded mx-2' : '' }}">
                                    <i class="bi bi-table"></i>
                                    Fee Structure
                                </a>
                            </li>
                        @endif


                        {{-- RECEIPTS --}}
                        @if(auth()->user()->hasPermission('manage_fees'))
                            <li class="nav-item">
                                <a href="{{ route('receipts.index') }}"
                                   class="nav-link text-white {{ request()->is('receipts*') ? 'active bg-primary rounded mx-2' : '' }}">
                                    <i class="bi bi-receipt"></i>
                                    Receipts
                                </a>
                            </li>
                        @endif


                        {{-- FEE STATEMENTS --}}
                        @if(auth()->user()->hasPermission('view_fees'))
                            <li class="nav-item">
                                <a href="{{ route('fee-statements.index') }}"
                                   class="nav-link text-white {{ request()->is('fee-statements*') ? 'active bg-primary rounded mx-2' : '' }}">
                                    <i class="bi bi-file-earmark-text"></i>
                                    Fee Statements
                                </a>
                            </li>
                        @endif


                        {{-- DEFAULTERS --}}
                        @if(auth()->user()->hasPermission('view_fees'))
                            <li class="nav-item">
                                <a href="#" class="nav-link text-white">
                                    <i class="bi bi-exclamation-circle"></i>
                                    Defaulters
                                </a>
                            </li>
                        @endif


                        {{-- FINANCE REPORTS --}}
                        @if(auth()->user()->hasPermission('view_fees'))
                            <li class="nav-item">
                                <a href="#" class="nav-link text-white">
                                    <i class="bi bi-bar-chart"></i>
                                    Finance Reports
                                </a>
                            </li>
                        @endif

                    </ul>

                </div>

            </li>

        @endif


        {{-- USER MANAGEMENT --}}
        @if(
            auth()->user()->hasPermission('manage_users') ||
            auth()->user()->hasPermission('manage_roles') ||
            auth()->user()->hasPermission('manage_permissions')
        )

            <li class="nav-item">

                <a class="nav-link text-white"
                   data-bs-toggle="collapse"
                   href="#userMenu"
                   role="button"
                   aria-expanded="{{ request()->is('users*') || request()->is('roles*') ? 'true' : 'false' }}">

                    <i class="bi bi-people-fill"></i>
                    User Management

                    <i class="bi bi-chevron-down float-end"></i>

                </a>


                <div class="collapse {{ request()->is('users*') || request()->is('roles*') ? 'show' : '' }}"
                     id="userMenu">

                    <ul class="nav flex-column ms-3">


                        {{-- USERS --}}
                        @if(auth()->user()->hasPermission('manage_users'))
                            <li class="nav-item">

                                <a href="{{ route('users.index') }}"
                                   class="nav-link text-white {{ request()->is('users*') ? 'active bg-primary rounded mx-2' : '' }}">

                                    <i class="bi bi-person"></i>
                                    Users

                                </a>

                            </li>
                        @endif


                        {{-- ROLES --}}
                        @if(auth()->user()->hasPermission('manage_roles'))
                            <li class="nav-item">

                                <a href="{{ route('roles.index') }}"
                                   class="nav-link text-white {{ request()->is('roles*') ? 'active bg-primary rounded mx-2' : '' }}">

                                    <i class="bi bi-shield-lock"></i>
                                    Roles

                                </a>

                            </li>
                        @endif

                    </ul>

                </div>

            </li>

        @endif


            </form>
        </li>

    </ul>

</div>