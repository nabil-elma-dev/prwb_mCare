<?php

declare(strict_types=1);

require_once "framework/Model.php";

class Drug extends Model {

    public function __construct(
        private ?int $id,
        private string $active_ingredient,
        private bool $is_allergenic,
        private int $dose_per_administration,
        private int $dose_per_day
    ) {
    }

    public function get_id(): ?int {
        return $this->id;
    }

    public function get_active_ingredient(): string {
        return $this->active_ingredient;
    }

    public function is_allergenic(): bool {
        return $this->is_allergenic;
    }

    public function get_dose_per_administration(): int {
        return $this->dose_per_administration;
    }

    public function get_dose_per_day(): int {
        return $this->dose_per_day;
    }

    public function get_times_per_day(): int {
        $times = 0;
        if ($this->dose_per_administration > 0) {
            $times = (int) ($this->dose_per_day / $this->dose_per_administration);
        }
        return $times;
    }

    public static function get_by_id(int $id): Drug|false {
        $drug = false;
        $stmt = self::execute("SELECT * FROM drugs WHERE id = :id", ["id" => $id]);
        $row = $stmt->fetch();
        if ($row !== false) {
            $drug = self::from_row($row);
        }
        return $drug;
    }

    public static function get_all(): array {
        $drugs = [];
        $query = self:: execute("SELECT * FROM drugs ORDER BY active_ingredient ");
        $rows = $query->fetchAll();
        foreach ($rows as $row) {
            $drugs[] = self::from_row($row);
        }
        return $drugs;
    }

    private static function from_row(array $row): Drug {
        return new Drug(
            (int) $row["id"],
            $row["active_ingredient"],
            (bool) $row["is_allergenic"],
            (int) $row["dose_per_administration"],
            (int) $row["dose_per_day"]
        );
    }
}
