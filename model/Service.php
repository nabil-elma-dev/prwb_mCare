<?php

declare(strict_types=1);

require_once "framework/Model.php";

class Service extends Model {

    public function __construct(
        private ?int $id,
        private string $name,
        private int $head_physician,
        private int $head_nurse
    ) {
    }

    public function get_id(): ?int {
        return $this->id;
    }

    public function get_name(): string {
        return $this->name;
    }

    public function get_physician_id(): int {
        return $this->head_physician;
    }

    public function get_nurse_id(): int {
        return $this->head_nurse;
    } 

    public static function get_by_id(int $id): Service|false {
        $service = false;
        $stmt = self::execute("SELECT * FROM services WHERE id = :id", ["id" => $id]);
        $row = $stmt->fetch();
        if ($row !== false) {
            $service = self::from_row($row);
        }
        return $service;
    }

    private static function from_row(array $row): Service {
        return new Service(
            (int) $row["id"],
            $row["name"],
            (int) $row["head_physician"],
            (int) $row["head_nurse"]
        );
    }
}
