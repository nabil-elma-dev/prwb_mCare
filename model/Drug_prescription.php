<?php

declare(strict_types=1);

require_once "framework/Model.php";
require_once "Drug.php";


class Drug_Prescription extends Model {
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
        return $this->end_date;
    }

    public function get_drug(): Drug {
        return Drug::get_by_id($this->drug_id);
    }

    public static function get_drug_prescriptions(int $prescription_id): array {
        $stmt = self::execute(" SELECT DISTINCT d_p.* 
                                FROM drug_prescriptions d_p 
                                    JOIN prescriptions p  ON p.id = d_p.prescription_id  
                                WHERE d_p.prescription_id = :prescription_id",
            ["prescription_id" => $prescription_id]
        );

        $records = $stmt->fetchAll();
        $drug_prescriptions = [];

        foreach ($records as $row) {
            $drug_prescription = self::object_builder_from_row($row);
            $drug_prescriptions[] = $drug_prescription;
        }

        return $drug_prescriptions;
    }
    
    // TODO: method checking count records on drug_administrations


    public static function get_by_id(int $id): Drug_prescription|false {
        $drug_prescription = false;
        $stmt = self::execute("SELECT * FROM drug_prescriptions WHERE id = :id", ["id" => $id]);
        $row = $stmt->fetch();
        if ($row !== false) {
            $drug_prescription = self::from_row($row);
        }
        return $drug_prescription;
    }

    private static function object_builder_from_row(array $row): Drug_Prescription {
        return new Drug_prescription(
            (int) $row["id"],
            $row["drug_id"],
            $row["prescription_id"],
            $row["end_date"]
        );
    }
}