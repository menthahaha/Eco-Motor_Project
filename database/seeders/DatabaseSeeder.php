<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\StorageCell;
use App\Models\Tariff;
use App\Models\User;
use App\Models\WheelSet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ecomotor.ru'],
            [
                'name' => 'Администратор Эко-Мотор',
                'password' => Hash::make('password'),
                'phone' => '+7 900 000-00-01',
                'role' => 'admin',
            ],
        );

        User::updateOrCreate(
            ['email' => 'admin@ya.ru'],
            [
                'name' => 'Администратор',
                'password' => Hash::make('12345Q!!'),
                'phone' => '+7 999 999-99-99',
                'role' => 'admin',
            ],
        );

        $client = User::updateOrCreate(
            ['email' => 'client@ecomotor.ru'],
            [
                'name' => 'Иван Петров',
                'password' => Hash::make('password'),
                'phone' => '+7 900 000-00-02',
                'role' => 'client',
            ],
        );

        $camry = Car::updateOrCreate(
            ['license_plate' => 'А123ВС777'],
            [
                'user_id' => $client->id,
                'brand' => 'Toyota',
                'model' => 'Camry',
                'year' => 2020,
            ],
        );

        $xTrail = Car::updateOrCreate(
            ['license_plate' => 'М456КТ777'],
            [
                'user_id' => $client->id,
                'brand' => 'Nissan',
                'model' => 'X-Trail',
                'year' => 2019,
            ],
        );

        WheelSet::updateOrCreate(
            [
                'user_id' => $client->id,
                'car_id' => $camry->id,
                'size' => 'R16',
                'season' => 'winter',
            ],
            [
                'type' => 'tires',
                'condition_notes' => 'Хорошее состояние, износ около 20%',
                'photo_path' => null,
            ],
        );

        WheelSet::updateOrCreate(
            [
                'user_id' => $client->id,
                'car_id' => $xTrail->id,
                'size' => 'R18',
                'season' => 'summer',
            ],
            [
                'type' => 'tires_with_rims',
                'condition_notes' => 'Комплект на дисках, требуется мойка перед хранением',
                'photo_path' => null,
            ],
        );

        for ($i = 1; $i <= 40; $i++) {
            StorageCell::updateOrCreate(
                ['cell_number' => 'A-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT)],
                [
                    'section' => 'A',
                    'level' => intdiv($i - 1, 10) + 1,
                    'capacity' => 1,
                    'status' => 'free',
                    'notes' => null,
                    'is_active' => true,
                ],
            );
        }

        Tariff::updateOrCreate(
            ['name' => 'Легковые автомобили R13-R16'],
            [
                'description' => 'Сезонное хранение шин легковых автомобилей радиусом R13-R16.',
                'price' => 550,
                'duration_days' => 30,
                'wheel_type' => 'tires',
                'is_active' => true,
            ],
        );

        Tariff::updateOrCreate(
            ['name' => 'Внедорожники R17-R20'],
            [
                'description' => 'Сезонное хранение шин внедорожников и кроссоверов радиусом R17-R20.',
                'price' => 700,
                'duration_days' => 30,
                'wheel_type' => 'tires',
                'is_active' => true,
            ],
        );

        Tariff::updateOrCreate(
            ['name' => 'Комплект на дисках'],
            [
                'description' => 'Хранение полного комплекта колес вместе с дисками.',
                'price' => 850,
                'duration_days' => 30,
                'wheel_type' => 'tires_with_rims',
                'is_active' => true,
            ],
        );
    }
}
