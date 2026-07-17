<?php

namespace App\Models;

class Equipment
{
    private static ?array $storage = null;

    public int $id;
    public int $company_id;
    public string $equipment_name;
    public string $equipment_type;
    public string $quantity;
    public string $unit;
    public string $year_acquired;
    public string $condition;
    public string $owner_type;
    public string $certificate_number;
    public string $status;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? 0;
        $this->company_id = $data['company_id'] ?? 0;
        $this->equipment_name = $data['equipment_name'] ?? '';
        $this->equipment_type = $data['equipment_type'] ?? '';
        $this->quantity = $data['quantity'] ?? '';
        $this->unit = $data['unit'] ?? '';
        $this->year_acquired = $data['year_acquired'] ?? '';
        $this->condition = $data['condition'] ?? '';
        $this->owner_type = $data['owner_type'] ?? '';
        $this->certificate_number = $data['certificate_number'] ?? '';
        $this->status = $data['status'] ?? 'active';
    }

    public static function all(): array
    {
        $records = self::loadStorage();
        return array_map(static fn (array $record): self => new self($record), $records);
    }

    public static function create(array $data): self
    {
        $storage = self::loadStorage();
        $equipment = new self($data);
        $equipment->id = count($storage) + 1;
        $storage[] = $equipment->toArray();
        self::saveStorage($storage);
        return $equipment;
    }

    public static function update(int $id, array $data): self
    {
        $storage = self::loadStorage();
        foreach ($storage as &$record) {
            if ($record['id'] == $id) {
                $record = array_merge($record, $data, ['id' => $id]);
                break;
            }
        }
        self::saveStorage($storage);
        return new self($storage[array_search($id, array_column($storage, 'id'))]);
    }

    public static function delete(int $id): bool
    {
        $storage = self::loadStorage();
        $index = array_search($id, array_column($storage, 'id'));
        if ($index !== false) {
            array_splice($storage, $index, 1);
            self::saveStorage($storage);
            return true;
        }
        return false;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'equipment_name' => $this->equipment_name,
            'equipment_type' => $this->equipment_type,
            'quantity' => $this->quantity,
            'unit' => $this->unit,
            'year_acquired' => $this->year_acquired,
            'condition' => $this->condition,
            'owner_type' => $this->owner_type,
            'certificate_number' => $this->certificate_number,
            'status' => $this->status,
        ];
    }

    private static function loadStorage(): array
    {
        if (self::$storage === null) {
            $path = __DIR__ . '/../../storage/equipments.json';
            if (!file_exists($path)) {
                self::$storage = [];
            } else {
                $json = file_get_contents($path);
                self::$storage = json_decode($json, true) ?? [];
            }
        }
        return self::$storage;
    }

    private static function saveStorage(array $data): void
    {
        $dir = __DIR__ . '/../../storage';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($dir . '/equipments.json', json_encode($data, JSON_PRETTY_PRINT));
        self::$storage = $data;
    }
}
