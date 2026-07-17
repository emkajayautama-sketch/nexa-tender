<?php

namespace App\Models;

class WorkExperience
{
    private static ?array $storage = null;

    public int $id;
    public int $company_id;
    public string $project_name;
    public string $client_name;
    public string $project_type;
    public string $start_date;
    public string $end_date;
    public string $value;
    public string $description;
    public string $status;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? 0;
        $this->company_id = $data['company_id'] ?? 0;
        $this->project_name = $data['project_name'] ?? '';
        $this->client_name = $data['client_name'] ?? '';
        $this->project_type = $data['project_type'] ?? '';
        $this->start_date = $data['start_date'] ?? '';
        $this->end_date = $data['end_date'] ?? '';
        $this->value = $data['value'] ?? '';
        $this->description = $data['description'] ?? '';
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
        $experience = new self($data);
        $experience->id = count($storage) + 1;
        $storage[] = $experience->toArray();
        self::saveStorage($storage);
        return $experience;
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
            'project_name' => $this->project_name,
            'client_name' => $this->client_name,
            'project_type' => $this->project_type,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'value' => $this->value,
            'description' => $this->description,
            'status' => $this->status,
        ];
    }

    private static function loadStorage(): array
    {
        if (self::$storage === null) {
            $path = __DIR__ . '/../../storage/work_experiences.json';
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
        file_put_contents($dir . '/work_experiences.json', json_encode($data, JSON_PRETTY_PRINT));
        self::$storage = $data;
    }
}
