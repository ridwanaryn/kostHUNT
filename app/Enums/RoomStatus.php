<?php

declare(strict_types=1);

namespace App\Enums;

enum RoomStatus: string
{
    case Available = 'available';
    case Occupied = 'occupied';
    case Upcoming = 'upcoming';
    case Hidden = 'hidden';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Available',
            self::Occupied => 'Occupied',
            self::Upcoming => 'Upcoming',
            self::Hidden => 'Hidden',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Available => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20',
            self::Occupied => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-600/15',
            self::Upcoming => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20',
            self::Hidden => 'bg-stone-100 text-stone-500 ring-1 ring-inset ring-stone-500/20',
        };
    }
}
