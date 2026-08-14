<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [

            // Dashboard
            [
                'name' => 'view_dashboard',
                'description' => 'View the school dashboard.',
            ],

            // Users & Roles
            [
                'name' => 'manage_users',
                'description' => 'Create, edit, view, deactivate and delete users.',
            ],
            [
                'name' => 'manage_roles',
                'description' => 'Create, edit and delete system roles.',
            ],
            [
                'name' => 'manage_permissions',
                'description' => 'Create, edit and delete system permissions.',
            ],

            // Students
            [
                'name' => 'view_students',
                'description' => 'View student records.',
            ],
            [
                'name' => 'create_students',
                'description' => 'Register new students.',
            ],
            [
                'name' => 'edit_students',
                'description' => 'Edit student information.',
            ],
            [
                'name' => 'delete_students',
                'description' => 'Delete student records.',
            ],

            // Teachers
            [
                'name' => 'view_teachers',
                'description' => 'View teacher records.',
            ],
            [
                'name' => 'manage_teachers',
                'description' => 'Create, edit and manage teachers.',
            ],

            // Classes & Subjects
            [
                'name' => 'manage_classes',
                'description' => 'Create, edit and manage school classes.',
            ],
            [
                'name' => 'manage_subjects',
                'description' => 'Create, edit and manage subjects.',
            ],
            [
                'name' => 'assign_subjects',
                'description' => 'Assign subjects to teachers and classes.',
            ],

            // Attendance
            [
                'name' => 'view_attendance',
                'description' => 'View student attendance records.',
            ],
            [
                'name' => 'manage_attendance',
                'description' => 'Record and manage student attendance.',
            ],

            // Examinations & Marks
            [
                'name' => 'manage_exams',
                'description' => 'Create and manage examinations and assessments.',
            ],
            [
                'name' => 'enter_marks',
                'description' => 'Enter and update student marks.',
            ],
            [
                'name' => 'view_marks',
                'description' => 'View student marks.',
            ],
            [
                'name' => 'view_mark_sheets',
                'description' => 'View class mark sheets.',
            ],
            [
                'name' => 'manage_report_cards',
                'description' => 'Generate and manage student report cards.',
            ],

            // Fees
            [
                'name' => 'view_fees',
                'description' => 'View student fee information.',
            ],
            [
                'name' => 'manage_fees',
                'description' => 'Record and manage school fee payments.',
            ],
            [
                'name' => 'manage_fee_structures',
                'description' => 'Create and manage school fee structures.',
            ],
            [
                'name' => 'view_financial_reports',
                'description' => 'View financial and fee reports.',
            ],

            // Library
            [
                'name' => 'manage_library',
                'description' => 'Manage books, borrowing and returns.',
            ],

            // Discipline
            [
                'name' => 'manage_discipline',
                'description' => 'Record and manage student discipline cases.',
            ],

            // Reports
            [
                'name' => 'view_academic_reports',
                'description' => 'View academic performance reports.',
            ],
            [
                'name' => 'view_student_reports',
                'description' => 'View student-related reports.',
            ],

            // System
            [
                'name' => 'manage_settings',
                'description' => 'Manage school system settings.',
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission['name']],
                ['description' => $permission['description']]
            );
        }
    }
}