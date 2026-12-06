<?php

namespace App\Services;

class DeliveryService
{
    protected array $districts = [
        'moscow' => ['name' => 'Москва', 'price' => 350],
        'spb' => ['name' => 'Санкт-Петербург', 'price' => 400],
        'central' => ['name' => 'Центральный ФО', 'price' => 500],
        'south' => ['name' => 'Южный ФО', 'price' => 600],
        'north' => ['name' => 'Северо-Западный ФО', 'price' => 550],
        'ural' => ['name' => 'Уральский ФО', 'price' => 700],
        'siberia' => ['name' => 'Сибирский ФО', 'price' => 800],
        'far_east' => ['name' => 'Дальневосточный ФО', 'price' => 1000],
    ];

    public function getDistricts(): array
    {
        return $this->districts;
    }

    public function getPrice(string $districtKey): int
    {
        return $this->districts[$districtKey]['price'] ?? 0;
    }

    public function getName(string $districtKey): string
    {
        return $this->districts[$districtKey]['name'] ?? '';
    }
}