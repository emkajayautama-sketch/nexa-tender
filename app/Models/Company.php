<?php

namespace App\Models;

class Company
{
    private static ?array $storage = null;

    public int $id;
    public string $name;
    public string $company_type;
    public string $address;
    public string $npwp;
    public string $nib;
    public string $director_name;
    public string $phone;
    public string $status;
    public string $header_image;
    public string $header_position;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? 0;
        $this->name = $data['name'] ?? '';
        $this->company_type = $data['company_type'] ?? 'PT';
        $this->address = $data['address'] ?? '';
        $this->npwp = $data['npwp'] ?? '';
        $this->nib = $data['nib'] ?? '';
        $this->director_name = $data['director_name'] ?? '';
        $this->phone = $data['phone'] ?? '';
        $this->status = $data['status'] ?? 'active';
        $this->header_image = $data['header_image'] ?? '';
        $this->header_position = $data['header_position'] ?? 'full';
    }

    public static function all(): array
    {
        $records = self::loadStorage();
        return array_map(static fn (array $record): self => new self($record), $records);
    }

    public static function create(array $data): self
    {
        $storage = self::loadStorage();
        $company = new self($data);
        $company->id = count($storage) + 1;
        $storage[] = $company->toArray();
        self::saveStorage($storage);
        return $company;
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
            'name' => $this->name,
            'company_type' => $this->company_type,
            'address' => $this->address,
            'npwp' => $this->npwp,
            'nib' => $this->nib,
            'director_name' => $this->director_name,
            'phone' => $this->phone,
            'status' => $this->status,
            'header_image' => $this->header_image,
            'header_position' => $this->header_position,
        ];
    }

    private static function loadStorage(): array
    {
        if (self::$storage !== null) {
            return self::$storage;
        }

        $file = self::storagePath();
        if (!file_exists($file)) {
            self::$storage = [];
            return self::$storage;
        }

        $content = file_get_contents($file);
        if ($content === false) {
            self::$storage = [];
            return self::$storage;
        }

        $decoded = json_decode($content, true);
        self::$storage = is_array($decoded) ? $decoded : [];
        return self::$storage;
    }

    private static function saveStorage(array $storage): void
    {
        $file = self::storagePath();
        $directory = dirname($file);
        if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
            throw new \RuntimeException('Unable to create storage directory: ' . $directory);
        }

        file_put_contents($file, json_encode($storage, JSON_PRETTY_PRINT));
        self::$storage = $storage;
    }

    private static function storagePath(): string
    {
        return __DIR__ . '/../../storage/companies.json';
    }
}
