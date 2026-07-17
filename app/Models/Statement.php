<?php

namespace App\Models;

class Statement
{
    private static ?array $storage = null;

    public int $id;
    public int $company_id;
    public string $statement_type;
    public string $statement_date;
    public string $statement_number;
    public string $subject;
    public string $content;
    public string $signatory_name;
    public string $signatory_position;
    public string $status;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? 0;
        $this->company_id = $data['company_id'] ?? 0;
        $this->statement_type = $data['statement_type'] ?? '';
        $this->statement_date = $data['statement_date'] ?? '';
        $this->statement_number = $data['statement_number'] ?? '';
        $this->subject = $data['subject'] ?? '';
        $this->content = $data['content'] ?? '';
        $this->signatory_name = $data['signatory_name'] ?? '';
        $this->signatory_position = $data['signatory_position'] ?? '';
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
        $statement = new self($data);
        $statement->id = count($storage) + 1;
        $storage[] = $statement->toArray();
        self::saveStorage($storage);
        return $statement;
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
            'statement_type' => $this->statement_type,
            'statement_date' => $this->statement_date,
            'statement_number' => $this->statement_number,
            'subject' => $this->subject,
            'content' => $this->content,
            'signatory_name' => $this->signatory_name,
            'signatory_position' => $this->signatory_position,
            'status' => $this->status,
        ];
    }

    private static function loadStorage(): array
    {
        if (self::$storage === null) {
            $path = __DIR__ . '/../../storage/statements.json';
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
        file_put_contents($dir . '/statements.json', json_encode($data, JSON_PRETTY_PRINT));
        self::$storage = $data;
    }
}
