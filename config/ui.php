<?php

/*
 * UI presentation configuration for the Benedicta prototype.
 * Navigation + demo schools live here so dashboards and the shell stay data-driven.
 * Real roles/permissions will later come from Spatie Permission + school memberships.
 */

return [

    'brands' => [
        'benedict' => [
            'code' => 'benedict',
            'name' => 'Benedicta Academy',
            'short' => 'Benedicta',
            'initial' => 'B',
            'brand' => 'benedict',
            'county' => 'Nakuru County',
        ],
        'savannah' => [
            'code' => 'savannah',
            'name' => "St. Savannah's Girls Secondary",
            'short' => "St. Savannah's",
            'initial' => 'S',
            'brand' => 'savannah',
            'county' => 'Kisumu County',
        ],
        'lake' => [
            'code' => 'lake',
            'name' => 'Lakeview Junior School',
            'short' => 'Lakeview',
            'initial' => 'L',
            'brand' => 'lake',
            'county' => 'Kisumu County',
        ],
        'acacia' => [
            'code' => 'acacia',
            'name' => 'Acacia CBC Academy',
            'short' => 'Acacia',
            'initial' => 'A',
            'brand' => 'acacia',
            'county' => 'Uasin Gishu County',
        ],
        'crimson' => [
            'code' => 'crimson',
            'name' => 'Crimson Heights Senior School',
            'short' => 'Crimson',
            'initial' => 'C',
            'brand' => 'crimson',
            'county' => 'Nairobi County',
        ],
    ],

    'roles' => [

        'admin' => [
            'label' => 'School Admin',
            'portal' => 'Admin Console',
            'tagline' => 'Whole-school overview & control',
            'user' => ['name' => 'Mrs. Wanjiku Kamau', 'role' => 'Head Teacher', 'initial' => 'WK', 'tone' => 'brand'],
            'nav' => [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'admin', 'mobile' => true],
                ['label' => 'Students', 'icon' => 'users', 'route' => null, 'badge' => '1,284', 'mobile' => true],
                ['label' => 'Admissions', 'icon' => 'user-plus', 'route' => null],
                ['label' => 'Staff', 'icon' => 'academic-cap', 'route' => null, 'badge' => '86'],
                ['label' => 'Academics', 'icon' => 'book-open', 'route' => null],
                ['label' => 'Attendance', 'icon' => 'clipboard-check', 'route' => null, 'mobile' => true],
                ['label' => 'Assessments', 'icon' => 'chart-bar', 'route' => null],
                ['label' => 'Timetable', 'icon' => 'calendar', 'route' => null],
                ['label' => 'Finance', 'icon' => 'banknotes', 'route' => null, 'mobile' => true],
                ['label' => 'Communications', 'icon' => 'chat', 'route' => null, 'badge' => '3'],
                ['label' => 'Reports', 'icon' => 'document-text', 'route' => null],
                ['label' => 'Audit Trail', 'icon' => 'shield-check', 'route' => null],
                ['label' => 'Settings', 'icon' => 'cog', 'route' => null],
            ],
        ],

        'bursar' => [
            'label' => 'Bursar',
            'portal' => 'Finance Office',
            'tagline' => 'Fees, payments & reconciliation',
            'user' => ['name' => 'Mr. John Ochieng', 'role' => 'School Bursar', 'initial' => 'JO', 'tone' => 'warning'],
            'nav' => [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'bursar', 'mobile' => true],
                ['label' => 'Invoices', 'icon' => 'document-text', 'route' => null, 'badge' => '214', 'mobile' => true],
                ['label' => 'Payments', 'icon' => 'banknotes', 'route' => null, 'mobile' => true],
                ['label' => 'M-Pesa', 'icon' => 'mobile', 'route' => null, 'badge' => '12', 'mobile' => true],
                ['label' => 'Expenses', 'icon' => 'credit-card', 'route' => null],
                ['label' => 'Bursaries', 'icon' => 'sparkles', 'route' => null],
                ['label' => 'Bank & Accounts', 'icon' => 'building', 'route' => null],
                ['label' => 'Arrears & Statements', 'icon' => 'receipt', 'route' => null],
                ['label' => 'Reports', 'icon' => 'chart-bar', 'route' => null],
                ['label' => 'Settings', 'icon' => 'cog', 'route' => null],
            ],
        ],

        'teacher' => [
            'label' => 'Teacher',
            'portal' => 'Teacher Workspace',
            'tagline' => 'Classes, attendance & gradebook',
            'user' => ['name' => 'Mr. Brian Kiprop', 'role' => 'Grade 7A Class Teacher', 'initial' => 'BK', 'tone' => 'info'],
            'nav' => [
                ['label' => 'Today', 'icon' => 'home', 'route' => 'teacher', 'mobile' => true],
                ['label' => 'Attendance', 'icon' => 'clipboard-check', 'route' => null, 'mobile' => true],
                ['label' => 'Gradebook', 'icon' => 'chart-bar', 'route' => null, 'badge' => '38', 'mobile' => true],
                ['label' => 'Timetable', 'icon' => 'calendar', 'route' => null, 'mobile' => true],
                ['label' => 'My Classes', 'icon' => 'academic-cap', 'route' => null],
                ['label' => 'Assessments', 'icon' => 'document-text', 'route' => null],
                ['label' => 'Reports', 'icon' => 'receipt', 'route' => null],
                ['label' => 'Messages', 'icon' => 'chat', 'route' => null, 'badge' => '2'],
                ['label' => 'Announcements', 'icon' => 'bell', 'route' => null],
                ['label' => 'Resources', 'icon' => 'book-open', 'route' => null],
            ],
        ],

        'parent' => [
            'label' => 'Parent',
            'portal' => 'Parent Portal',
            'tagline' => 'Your children, at a glance',
            'user' => ['name' => 'Mr. David Mwangi', 'role' => 'Parent of Brian & Mercy', 'initial' => 'DM', 'tone' => 'success'],
            'nav' => [
                ['label' => 'Home', 'icon' => 'home', 'route' => 'parent', 'mobile' => true],
                ['label' => 'Fees', 'icon' => 'banknotes', 'route' => null, 'badge' => '18.4K', 'mobile' => true],
                ['label' => 'Academics', 'icon' => 'academic-cap', 'route' => null, 'mobile' => true],
                ['label' => 'Messages', 'icon' => 'chat', 'route' => null, 'badge' => '1', 'mobile' => true],
                ['label' => 'Report Cards', 'icon' => 'document-text', 'route' => null],
                ['label' => 'Attendance', 'icon' => 'clipboard-check', 'route' => null],
                ['label' => 'Timetable', 'icon' => 'calendar', 'route' => null],
                ['label' => 'Announcements', 'icon' => 'bell', 'route' => null],
                ['label' => 'Transport', 'icon' => 'bus', 'route' => null],
                ['label' => 'Settings', 'icon' => 'cog', 'route' => null],
            ],
        ],

        'student' => [
            'label' => 'Student',
            'portal' => 'Student Space',
            'tagline' => 'Grade 7A · CBC Junior Secondary',
            'user' => ['name' => 'Brian Mwangi', 'role' => 'Adm. 2026/0142', 'initial' => 'BM', 'tone' => 'purple'],
            'nav' => [
                ['label' => 'Home', 'icon' => 'home', 'route' => 'student', 'mobile' => true],
                ['label' => 'Timetable', 'icon' => 'calendar', 'route' => null, 'mobile' => true],
                ['label' => 'Results', 'icon' => 'chart-bar', 'route' => null, 'mobile' => true],
                ['label' => 'My Work', 'icon' => 'book-open', 'route' => null, 'mobile' => true],
                ['label' => 'Attendance', 'icon' => 'clipboard-check', 'route' => null],
                ['label' => 'Announcements', 'icon' => 'bell', 'route' => null],
                ['label' => 'Clubs', 'icon' => 'sparkles', 'route' => null],
                ['label' => 'Library', 'icon' => 'academic-cap', 'route' => null],
            ],
        ],
    ],
];
