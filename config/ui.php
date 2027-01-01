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
                ['label' => 'Learners', 'icon' => 'users', 'route' => 'students.index', 'mobile' => true],
                ['label' => 'Admit learner', 'icon' => 'user-plus', 'route' => 'students.create'],
                ['label' => 'Families & siblings', 'icon' => 'heart', 'route' => 'families.index'],
                ['label' => 'Classes', 'icon' => 'academic-cap', 'route' => 'classes.index', 'mobile' => true],
                ['label' => 'Transfers', 'icon' => 'switch', 'route' => 'transfers.index'],
                ['label' => 'Import/Export', 'icon' => 'download', 'route' => 'data.index', 'mobile' => true],
                ['label' => 'Attendance', 'icon' => 'clipboard-check', 'route' => null],
                ['label' => 'Assessments', 'icon' => 'chart-bar', 'route' => null],
                ['label' => 'Timetable', 'icon' => 'calendar', 'route' => null],
                ['label' => 'Finance', 'icon' => 'banknotes', 'route' => null],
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
                ['label' => 'Finance overview', 'icon' => 'chart-bar', 'route' => 'finance.index'],
                ['label' => 'Invoices', 'icon' => 'document-text', 'route' => 'finance.invoices', 'mobile' => true],
                ['label' => 'Fee structures', 'icon' => 'academic-cap', 'route' => 'finance.structures'],
                ['label' => 'Bursaries', 'icon' => 'sparkles', 'route' => 'finance.bursaries'],
                ['label' => 'M-Pesa', 'icon' => 'mobile', 'route' => 'finance.mpesa', 'mobile' => true],
                ['label' => 'Alerts & SMS', 'icon' => 'bell', 'route' => 'notifications.index'],
                ['label' => 'Audit log', 'icon' => 'shield-check', 'route' => 'finance.audit'],
                ['label' => 'Expenses', 'icon' => 'credit-card', 'route' => null],
                ['label' => 'Bank & Accounts', 'icon' => 'building', 'route' => null],
                ['label' => 'Reports', 'icon' => 'receipt', 'route' => null],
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
                ['label' => 'Attendance', 'icon' => 'clipboard-check', 'route' => 'teacher.attendance', 'mobile' => true],
                ['label' => 'CBC Assessments', 'icon' => 'chart-bar', 'route' => 'teacher.assessments', 'mobile' => true],
                ['label' => 'Homework', 'icon' => 'book-open', 'route' => 'teacher.homework', 'mobile' => true],
                ['label' => 'Report cards', 'icon' => 'document-text', 'route' => 'teacher.report-cards'],
                ['label' => 'Classes & subjects', 'icon' => 'academic-cap', 'route' => null],
                ['label' => 'Timetable', 'icon' => 'calendar', 'route' => null],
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
                ['label' => 'Messages', 'icon' => 'chat', 'route' => 'parent.messages', 'badge' => '1', 'mobile' => true],
                ['label' => 'Fees & Pay', 'icon' => 'banknotes', 'route' => 'parent', 'mobile' => true],
                ['label' => 'Results', 'icon' => 'academic-cap', 'route' => 'parent', 'mobile' => true],
                ['label' => 'Attendance', 'icon' => 'clipboard-check', 'route' => 'parent'],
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
                ['label' => 'Timetable', 'icon' => 'calendar', 'route' => 'student', 'mobile' => true],
                ['label' => 'Homework', 'icon' => 'book-open', 'route' => 'student', 'mobile' => true],
                ['label' => 'Progress', 'icon' => 'chart-bar', 'route' => 'student', 'mobile' => true],
                ['label' => 'Badges', 'icon' => 'sparkles', 'route' => 'student'],
                ['label' => 'Attendance', 'icon' => 'clipboard-check', 'route' => 'student'],
                ['label' => 'Announcements', 'icon' => 'bell', 'route' => null],
                ['label' => 'Library', 'icon' => 'academic-cap', 'route' => null],
            ],
        ],
    ],
];
