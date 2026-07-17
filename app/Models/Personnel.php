<?php

namespace App\Models;

class Personnel
{
    private static ?array $storage = null;

    public int $id;
    public int $company_id;
    public string $name;
    public string $position;
    public string $education;
    public string $specialty;
    public string $certificate;
    public string $experience_years;
    public string $phone;
    public string $email;
    public string $status;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? 0;
        $this->company_id = $data['company_id'] ?? 0;
        $this->name = $data['name'] ?? '';
        $this->position = $data['position'] ?? '';
        $this->education = $data['education'] ?? '';
        $this->specialty = $data['specialty'] ?? '';
        $this->certificate = $data['certificate'] ?? '';
        $this->experience_years = $data['experience_years'] ?? '';
        $this->phone = $data['phone'] ?? '';
        $this->email = $data['email'] ?? '';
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
        $personnel = new self($data);
        $personnel->id = count($storage) + 1;
        $storage[] = $personnel->toArray();
        self::saveStorage($storage);
        return $personnel;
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
            'name' => $this->name,
            'position' => $this->position,
            'education' => $this->education,
            'specialty' => $this->specialty,
            'certificate' => $this->certificate,
            'experience_years' => $this->experience_years,
            'phone' => $this->phone,
            'email' => $this->email,
            'status' => $this->status,
        ];
    }

    private static function loadStorage(): array
    {
        if (self::$storage === null) {
            $path = __DIR__ . '/../../storage/personnels.json';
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
        file_put_contents($dir . '/personnels.json', json_encode($data, JSON_PRETTY_PRINT));
        self::$storage = $data;
    }
}
