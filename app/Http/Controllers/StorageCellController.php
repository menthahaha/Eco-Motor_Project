<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\StorageCell;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StorageCellController extends Controller
{
    public function index(): JsonResponse
    {
        $cells = StorageCell::where('is_active', true)
            ->orderBy('cell_number')
            ->get();

        return response()->json([
            'storage_cells' => $this->withActualStatuses($cells),
        ]);
    }

    public function adminIndex(): JsonResponse
    {
        $cells = StorageCell::orderBy('cell_number')->get();

        return response()->json([
            'storage_cells' => $this->withActualStatuses($cells),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $storageCell = StorageCell::create($request->validate($this->rules()));

        return response()->json([
            'message' => 'Складская ячейка успешно создана',
            'storage_cell' => $storageCell,
        ], 201);
    }

    public function update(Request $request, StorageCell $storageCell): JsonResponse
    {
        $storageCell->update($request->validate($this->rules($storageCell)));

        return response()->json([
            'message' => 'Складская ячейка успешно обновлена',
            'storage_cell' => $storageCell,
        ]);
    }

    private function rules(?StorageCell $storageCell = null): array
    {
        return [
            'cell_number' => [
                'required',
                'string',
                Rule::unique('storage_cells', 'cell_number')->ignore($storageCell?->id),
            ],
            'section' => ['nullable', 'string', 'max:100'],
            'level' => ['nullable', 'integer', 'min:1'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'in:free,reserved,occupied,unavailable'],
            'notes' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    private function withActualStatuses($cells)
    {
        $cellIds = $cells->pluck('id');

        $occupiedIds = Booking::whereIn('storage_cell_id', $cellIds)
            ->whereIn('status', ['confirmed', 'active'])
            ->pluck('storage_cell_id')
            ->all();

        $reservedIds = Booking::whereIn('storage_cell_id', $cellIds)
            ->where('status', 'created')
            ->pluck('storage_cell_id')
            ->all();

        return $cells->map(function (StorageCell $cell) use ($occupiedIds, $reservedIds) {
            if ($cell->status !== 'unavailable') {
                if (in_array($cell->id, $occupiedIds, true)) {
                    $cell->status = 'occupied';
                } elseif (in_array($cell->id, $reservedIds, true)) {
                    $cell->status = 'reserved';
                } else {
                    $cell->status = 'free';
                }
            }

            return $cell;
        })->values();
    }
}
