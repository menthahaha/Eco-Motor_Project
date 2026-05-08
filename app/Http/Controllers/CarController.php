<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'cars' => $request->user()->cars()->latest()->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules());

        $car = $request->user()->cars()->create($data);

        return response()->json([
            'message' => 'Автомобиль успешно добавлен',
            'car' => $car,
        ], 201);
    }

    public function show(Request $request, Car $car): JsonResponse
    {
        if ($car->user_id !== $request->user()->id) {
            return $this->forbidden();
        }

        return response()->json([
            'car' => $car,
        ]);
    }

    public function update(Request $request, Car $car): JsonResponse
    {
        if ($car->user_id !== $request->user()->id) {
            return $this->forbidden();
        }

        $data = $request->validate($this->rules());
        $car->update($data);

        return response()->json([
            'message' => 'Автомобиль успешно обновлен',
            'car' => $car,
        ]);
    }

    public function destroy(Request $request, Car $car): JsonResponse
    {
        if ($car->user_id !== $request->user()->id) {
            return $this->forbidden();
        }

        $car->delete();

        return response()->json([
            'message' => 'Автомобиль успешно удален',
        ]);
    }

    private function rules(): array
    {
        return [
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['nullable', 'integer', 'min:1980', 'max:' . (now()->year + 1)],
            'license_plate' => ['nullable', 'string', 'max:20'],
        ];
    }

    private function forbidden(): JsonResponse
    {
        return response()->json([
            'message' => 'Доступ запрещен',
        ], 403);
    }
}
