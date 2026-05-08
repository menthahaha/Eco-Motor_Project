<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\WheelSet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WheelSetController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $wheelSets = $request->user()
            ->wheelSets()
            ->with('car')
            ->latest()
            ->get();

        return response()->json([
            'wheel_sets' => $wheelSets,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules());

        if (! $this->carBelongsToUser($data['car_id'], $request->user()->id)) {
            return response()->json([
                'message' => 'Выбранный автомобиль не принадлежит текущему пользователю',
            ], 403);
        }

        $wheelSet = $request->user()->wheelSets()->create($data);

        return response()->json([
            'message' => 'Комплект колес успешно добавлен',
            'wheel_set' => $wheelSet->load('car'),
        ], 201);
    }

    public function show(Request $request, WheelSet $wheelSet): JsonResponse
    {
        if ($wheelSet->user_id !== $request->user()->id) {
            return $this->forbidden();
        }

        return response()->json([
            'wheel_set' => $wheelSet->load('car'),
        ]);
    }

    public function update(Request $request, WheelSet $wheelSet): JsonResponse
    {
        if ($wheelSet->user_id !== $request->user()->id) {
            return $this->forbidden();
        }

        $data = $request->validate($this->rules());

        if (! $this->carBelongsToUser($data['car_id'], $request->user()->id)) {
            return response()->json([
                'message' => 'Выбранный автомобиль не принадлежит текущему пользователю',
            ], 403);
        }

        $wheelSet->update($data);

        return response()->json([
            'message' => 'Комплект колес успешно обновлен',
            'wheel_set' => $wheelSet->load('car'),
        ]);
    }

    public function destroy(Request $request, WheelSet $wheelSet): JsonResponse
    {
        if ($wheelSet->user_id !== $request->user()->id) {
            return $this->forbidden();
        }

        $wheelSet->delete();

        return response()->json([
            'message' => 'Комплект колес успешно удален',
        ]);
    }

    private function rules(): array
    {
        return [
            'car_id' => ['required', 'exists:cars,id'],
            'size' => ['required', 'string', 'max:30'],
            'season' => ['required', 'in:summer,winter,all_season'],
            'type' => ['required', 'in:tires,tires_with_rims'],
            'condition_notes' => ['nullable', 'string'],
            'photo_path' => ['nullable', 'string'],
        ];
    }

    private function carBelongsToUser(int|string $carId, int $userId): bool
    {
        return Car::where('id', $carId)
            ->where('user_id', $userId)
            ->exists();
    }

    private function forbidden(): JsonResponse
    {
        return response()->json([
            'message' => 'Доступ запрещен',
        ], 403);
    }
}
