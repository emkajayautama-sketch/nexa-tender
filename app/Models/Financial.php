<?php

namespace App\Models;

class Financial
{
    private static ?array $storage = null;

    public int $id;
    public int $company_id;
    public string $financial_year;
    public string $revenue;
    public string $cost;
    public string $profit;
    public string $assets;
    public string $liabilities;
    public string $equity;
    public string $working_capital;
    public string $status;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? 0;
        $this->company_id = $data['company_id'] ?? 0;
        $this->financial_year = $data['financial_year'] ?? '';
        $this->revenue = $data['revenue'] ?? '';
        $this->cost = $data['cost'] ?? '';
        $this->profit = $data['profit'] ?? '';
        $this->assets = $data['assets'] ?? '';
        $this->liabilities = $data['liabilities'] ?? '';
        $this->equity = $data['equity'] ?? '';
        $this->working_capital = $data['working_capital'] ?? '';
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
        $financial = new self($data);
        $financial->id = count($storage) + 1;
        $storage[] = $financial->toArray();
        self::saveStorage($storage);
        return $financial;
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
            'financial_year' => $this->financial_year,
            'revenue' => $this->revenue,
            'cost' => $this->cost,
            'profit' => $this->profit,
            'assets' => $this->assets,
            'liabilities' => $this->liabilities,
            'equity' => $this->equity,
            'working_capital' => $this->working_capital,
            'status' => $this->status,
        ];
    }

    private static function loadStorage(): array
    {
        if (self::$storage === null) {
            $path = __DIR__ . '/../../storage/financials.json';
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
        file_put_contents($dir . '/financials.json', json_encode($data, JSON_PRETTY_PRINT));
        self::$storage = $data;
    }
}
