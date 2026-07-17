<?php

namespace App\Models;

class TenderPackage
{
    private static ?array $storage = null;

    public int $id;
    public int $company_id;
    public string $package_name;
    public string $institution;
    public string $program_name;
    public string $activity_name;
    public string $sub_activity_name;
    public string $work_name;
    public string $location;
    public string $fiscal_year;
    public float $package_value;
    public string $minimum_requirement;
    public string $submission_deadline;
    public string $status;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? 0;
        $this->company_id = $data['company_id'] ?? 0;
        $this->package_name = $data['package_name'] ?? '';
        $this->institution = $data['institution'] ?? '';
        $this->program_name = $data['program_name'] ?? '';
        $this->activity_name = $data['activity_name'] ?? '';
        $this->sub_activity_name = $data['sub_activity_name'] ?? '';
        $this->work_name = $data['work_name'] ?? '';
        $this->location = $data['location'] ?? '';
        $this->fiscal_year = $data['fiscal_year'] ?? '';
        $this->package_value = (float)($data['package_value'] ?? 0);
        $this->minimum_requirement = $data['minimum_requirement'] ?? '';
        $this->submission_deadline = $data['submission_deadline'] ?? '';
        $this->status = $data['status'] ?? 'draft';
    }

    public static function all(): array
    {
        $records = self::loadStorage();
        return array_map(static fn (array $record): self => new self($record), $records);
    }

    public static function create(array $data): self
    {
        $storage = self::loadStorage();
        $package = new self($data);
        $package->id = count($storage) + 1;
        $storage[] = $package->toArray();
        self::saveStorage($storage);
        return $package;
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
            'package_name' => $this->package_name,
            'institution' => $this->institution,
            'program_name' => $this->program_name,
            'activity_name' => $this->activity_name,
            'sub_activity_name' => $this->sub_activity_name,
            'work_name' => $this->work_name,
            'location' => $this->location,
            'fiscal_year' => $this->fiscal_year,
            'package_value' => $this->package_value,
            'minimum_requirement' => $this->minimum_requirement,
            'submission_deadline' => $this->submission_deadline,
            'status' => $this->status,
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
        return __DIR__ . '/../../storage/tender_packages.json';
    }
}
