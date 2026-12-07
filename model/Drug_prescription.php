<?php

declare(strict_types=1);

require_once "framework/Model.php";

class Drug extends Model {
    public function __construct(
        private ?int $id,
        private int $drug_id,
        private int $prescription_id,
        private string $end_date
    ) {
    }

    public function get_id(): ?int {
        return $this->id;
    }

    public function get_drug_id(): int {
        return $this->drug_id;
    }

    public function get_prescription_id(): int {
        return $this->prescription_id;
    }

    public function get_end_date(): string {
        return $this->id;
    }

    public static function get_by_id(int $id): Drug_prescription|false {
        $drug_prescription = false;
        $stmt = self::execute("SELECT * FROM drug_prescriptions WHERE id = :id", ["id" => $id]);
        $row = $stmt->fetch();
        if ($row !== false) {
            $drug_prescription = self::from_row($row);
        }
        return $drug_prescription;
    }

    private static function from_row(array $row): Drug {
        return new Drug(
            (int) $row["id"],
            $row["drug_id"],
            $row["prescription_id"],
            $row["end_date"]
        );
    }
}