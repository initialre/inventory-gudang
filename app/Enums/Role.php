<?php

namespace App\Enums;

enum Role: string
{
    case STAFF_GUDANG = 'staff_gudang';
    case ADMIN = 'admin';
    case COST_CONTROL = 'cost_control';
    case SUPER_USER = 'super_user';

    public function label(): string
    {
        return match($this) {
            self::STAFF_GUDANG => 'Staff Gudang',
            self::ADMIN => 'Admin',
            self::COST_CONTROL => 'Cost Control',
            self::SUPER_USER => 'Super User',
        };
    }

    public function canInputStock(): bool
    {
        return in_array($this, [self::STAFF_GUDANG, self::SUPER_USER]);
    }

    public function canEditBarang(): bool
    {
        return in_array($this, [self::STAFF_GUDANG, self::ADMIN, self::SUPER_USER]);
    }

    public function canDeleteBarang(): bool
    {
        return in_array($this, [self::STAFF_GUDANG, self::SUPER_USER]);
    }

    public function canApproveStock(): bool
    {
        return in_array($this, [self::ADMIN, self::SUPER_USER]);
    }


    public function canViewReports(): bool
    {
        return in_array($this, [self::STAFF_GUDANG, self::ADMIN, self::COST_CONTROL, self::SUPER_USER]);
    }


    public function canViewCharts(): bool
    {
        return $this === self::COST_CONTROL || $this === self::SUPER_USER;
    }

    public function isSuperUser(): bool
    {
        return $this === self::SUPER_USER;
    }
}

