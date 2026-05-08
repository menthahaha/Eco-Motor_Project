<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\StorageCell;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private const BOOKING_STATUSES = ['created', 'confirmed', 'active', 'completed', 'cancelled'];

    public function users(): JsonResponse
    {
        return response()->json([
            'users' => User::withCount(['cars', 'wheelSets', 'bookings'])
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function bookings(): JsonResponse
    {
        return response()->json([
            'bookings' => Booking::with(['user', 'wheelSet.car', 'storageCell', 'tariff'])
                ->latest()
                ->get(),
        ]);
    }

    public function updateBookingStatus(Request $request, Booking $booking): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', self::BOOKING_STATUSES)],
        ]);

        $booking->update([
            'status' => $data['status'],
        ]);

        $this->refreshStorageCellStatus($booking->storageCell);

        return response()->json([
            'message' => 'Статус бронирования обновлен',
            'booking' => $booking->fresh(['user', 'wheelSet.car', 'storageCell', 'tariff']),
        ]);
    }

    public function storageLoad(): JsonResponse
    {
        $today = now()->toDateString();
        $activeCells = StorageCell::where('is_active', true)->count();

        $busyCells = Booking::whereIn('status', ['created', 'confirmed', 'active'])
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->distinct()
            ->count('storage_cell_id');

        $statuses = StorageCell::where('is_active', true)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return response()->json([
            'active_cells' => $activeCells,
            'busy_cells_today' => $busyCells,
            'free_cells_today' => max(0, $activeCells - $busyCells),
            'load_percent' => $activeCells > 0 ? round(($busyCells / $activeCells) * 100, 2) : 0,
            'cell_statuses' => $statuses,
        ]);
    }

    private function refreshStorageCellStatus(StorageCell $storageCell): void
    {
        if ($storageCell->status === 'unavailable') {
            return;
        }

        $hasConfirmedBooking = $storageCell->bookings()
            ->whereIn('status', ['confirmed', 'active'])
            ->exists();

        if ($hasConfirmedBooking) {
            $storageCell->update(['status' => 'occupied']);
            return;
        }

        $hasPendingBooking = $storageCell->bookings()
            ->where('status', 'created')
            ->exists();

        $storageCell->update([
            'status' => $hasPendingBooking ? 'reserved' : 'free',
        ]);
    }
}
