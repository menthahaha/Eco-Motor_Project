<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\StorageCell;
use App\Models\Tariff;
use App\Models\WheelSet;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    private const BUSY_STATUSES = ['created', 'confirmed', 'active'];

    public function index(Request $request): JsonResponse
    {
        $bookings = $request->user()
            ->bookings()
            ->with(['wheelSet.car', 'storageCell', 'tariff'])
            ->latest()
            ->get();

        return response()->json([
            'bookings' => $bookings,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'wheel_set_id' => ['required', 'exists:wheel_sets,id'],
            'storage_cell_id' => ['required', 'exists:storage_cells,id'],
            'tariff_id' => ['required', 'exists:tariffs,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'comment' => ['nullable', 'string'],
        ]);

        $user = $request->user();
        $wheelSet = WheelSet::findOrFail($data['wheel_set_id']);

        if ($wheelSet->user_id !== $user->id) {
            return response()->json([
                'message' => 'Комплект колес не принадлежит текущему пользователю',
            ], 403);
        }

        $storageCell = StorageCell::findOrFail($data['storage_cell_id']);

        if (! $storageCell->is_active || $storageCell->status === 'unavailable') {
            return response()->json([
                'message' => 'Выбранная ячейка недоступна',
            ], 422);
        }

        $tariff = Tariff::findOrFail($data['tariff_id']);

        if (! $tariff->is_active) {
            return response()->json([
                'message' => 'Выбранный тариф недоступен',
            ], 422);
        }

        $startDate = Carbon::parse($data['start_date'])->startOfDay();
        $endDate = Carbon::parse($data['end_date'])->startOfDay();

        // Проверка доступности ячейки: периоды пересекаются, если старое начало <= новому концу
        // и старый конец >= новому началу.
        $hasConflict = Booking::where('storage_cell_id', $storageCell->id)
            ->whereIn('status', self::BUSY_STATUSES)
            ->whereDate('start_date', '<=', $endDate)
            ->whereDate('end_date', '>=', $startDate)
            ->exists();

        if ($hasConflict) {
            return response()->json([
                'message' => 'Выбранная ячейка недоступна на указанный период',
            ], 422);
        }

        $storageDays = max(1, (int) $startDate->diffInDays($endDate));

        // Расчет стоимости по формуле из ТЗ: цена тарифа * (дни хранения / срок тарифа).
        $totalPrice = round($tariff->price * ($storageDays / $tariff->duration_days), 2);

        $booking = Booking::create([
            'user_id' => $user->id,
            'wheel_set_id' => $wheelSet->id,
            'storage_cell_id' => $storageCell->id,
            'tariff_id' => $tariff->id,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'status' => 'created',
            'total_price' => $totalPrice,
            'comment' => $data['comment'] ?? null,
        ]);

        $storageCell->update(['status' => 'reserved']);

        return response()->json([
            'message' => 'Бронирование успешно создано',
            'booking' => $booking->load(['wheelSet.car', 'storageCell', 'tariff']),
        ], 201);
    }

    public function show(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            return $this->forbidden();
        }

        return response()->json([
            'booking' => $booking->load(['wheelSet.car', 'storageCell', 'tariff']),
        ]);
    }

    public function destroy(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            return $this->forbidden();
        }

        $booking->update([
            'status' => 'cancelled',
        ]);

        $this->refreshStorageCellStatus($booking->storageCell);

        return response()->json([
            'message' => 'Бронирование отменено',
            'booking' => $booking->fresh(['wheelSet.car', 'storageCell', 'tariff']),
        ]);
    }

    private function forbidden(): JsonResponse
    {
        return response()->json([
            'message' => 'Доступ запрещен',
        ], 403);
    }

    private function refreshStorageCellStatus(StorageCell $storageCell): void
    {
        $hasBusyBooking = $storageCell->bookings()
            ->whereIn('status', self::BUSY_STATUSES)
            ->exists();

        if (! $hasBusyBooking && $storageCell->status !== 'unavailable') {
            $storageCell->update(['status' => 'free']);
        }
    }
}
