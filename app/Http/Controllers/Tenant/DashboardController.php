<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant;

use App\Enums\BookingStatus;
use App\Enums\InvoiceStatus;
use App\Enums\MaintenanceStatus;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user === null) {
            abort(401);
        }

        $bookings = $user->bookings()
            ->with(['room.building', 'room.photos'])
            ->latest()
            ->take(5)
            ->get();

        $activeBooking = $user->bookings()
            ->whereIn('status', [BookingStatus::Active, BookingStatus::TerminationRequested])
            ->with(['room.building', 'room.photos', 'invoices'])
            ->orderBy('start_date')
            ->first()
            ?? $user->bookings()
                ->where('status', BookingStatus::Upcoming)
                ->with(['room.building', 'room.photos', 'invoices'])
                ->orderBy('start_date')
                ->first();

        $unpaidInvoices = Invoice::query()
            ->where('status', InvoiceStatus::Unpaid)
            ->whereHas('booking', fn ($query) => $query->where('tenant_id', $user->id))
            ->with(['booking.room'])
            ->orderBy('due_date')
            ->take(5)
            ->get();

        $openMaintenanceCount = MaintenanceRequest::query()
            ->where('tenant_id', $user->id)
            ->where('status', '!=', MaintenanceStatus::Resolved)
            ->count();

        return view('tenant.dashboard', [
            'bookings' => $bookings,
            'activeBooking' => $activeBooking,
            'unpaidInvoices' => $unpaidInvoices,
            'favoritesCount' => $user->favoriteRooms()->count(),
            'unreadNotifications' => $user->unreadNotifications()->count(),
            'openMaintenanceCount' => $openMaintenanceCount,
        ]);
    }
}
