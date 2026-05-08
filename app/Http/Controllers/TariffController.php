<?php

namespace App\Http\Controllers;

use App\Models\Tariff;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TariffController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'tariffs' => Tariff::where('is_active', true)->orderBy('price')->get(),
        ]);
    }

    public function adminIndex(): JsonResponse
    {
        return response()->json([
            'tariffs' => Tariff::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $tariff = Tariff::create($request->validate($this->rules()));

        return response()->json([
            'message' => 'Тариф успешно создан',
            'tariff' => $tariff,
        ], 201);
    }

    public function update(Request $request, Tariff $tariff): JsonResponse
    {
        $tariff->update($request->validate($this->rules()));

        return response()->json([
            'message' => 'Тариф успешно обновлен',
            'tariff' => $tariff,
        ]);
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'wheel_type' => ['required', 'string', 'max:30'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
