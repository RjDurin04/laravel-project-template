<?php

namespace App\Enums;

enum Permission: string
{
    case AccessAdmin = 'admin.access';
    case AccessStaff = 'staff.access';
    case AccessClient = 'client.access';
    case ViewUsers = 'users.view';
    case ManageUsers = 'users.manage';
    case ViewReports = 'reports.view';
    case ManageSettings = 'settings.manage';

    public function label(): string
    {
        return match ($this) {
            self::AccessAdmin => 'Access admin area',
            self::AccessStaff => 'Access staff area',
            self::AccessClient => 'Access client area',
            self::ViewUsers => 'View users',
            self::ManageUsers => 'Manage users',
            self::ViewReports => 'View reports',
            self::ManageSettings => 'Manage settings',
        };
    }
}
