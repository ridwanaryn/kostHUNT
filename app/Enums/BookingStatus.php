<?php

declare(strict_types=1);

namespace App\Enums;

enum BookingStatus: string
{
    case Upcoming = 'upcoming';
    case Active = 'active';
    case TerminationRequested = 'termination_requested';
    case Completed = 'completed';
    case Terminated = 'terminated';

    public function label(): string
    {
        return match ($this) {
            self::Upcoming => 'Upcoming',
            self::Active => 'Active',
            self::TerminationRequested => 'Termination requested',
            self::Completed => 'Completed',
            self::Terminated => 'Terminated',
        };
    }

    public function occupiesRoom(): bool
    {
        return in_array($this, [
            self::Upcoming,
            self::Active,
            self::TerminationRequested,
        ], true);
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Upcoming => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20',
            self::Active => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20',
            self::TerminationRequested => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/20',
            self::Completed => 'bg-sky-50 text-sky-700 ring-1 ring-inset ring-sky-600/20',
            self::Terminated => 'bg-stone-100 text-stone-600 ring-1 ring-inset ring-stone-500/20',
        };
    }
}
