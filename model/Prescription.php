<?php
declare(strict_types=1);
require_once "framework/Model.php";
require_once "utils/AppTime.php";
require_once "Drug_prescription.php";
require_once "Stay.php";
require_once "Employee.php";

class Prescription extends Model {
    public function __construct(
        private ?int $id,
        private Stay $stay,
        private Employee $physician,
        private string $start_date,
        private ?Employee $nurse_id = null,
        private ?bool $is_validated = null
    ) {
    }

    public function get_id(): mixed {
        return $this->id;
    }

    public function get_stay(): Stay {
        return $this->stay;
    }

    public function get_nurse(): Employee {
        return $this->nurse;
    }


    public function nurse_exists(): bool {
        return $this->nurse !== null;
    }

    public function get_physician(): Employee {
        return $this->physician;
    }

    public function get_start_date(): string {
        return $this->start_date;
    }

    public function get_is_validated(): bool {
        return $this->is_validated;
    }

    public function validaiton_submitted(): bool {
        return $this->is_validated !== null;
    }

    public function get_drug_prescriptions(): array {
        return Drug_prescription::get_drug_prescriptions($this->id);
    }
    
    public static function get_prescriptions_by_stay_id(int $stay_id): array {
        $stmt = self::execute(" SELECT DISTINCT p.* 
                                FROM prescriptions p 
                                    JOIN drug_prescriptions d_p ON p.id = d_p.prescription_id  
                                WHERE p.stay_id = :stay_id
                                    AND DATE(:current_date) BETWEEN p.start_date AND d_p.end_date",
            ["stay_id" => $stay_id, "current_date" => AppTime::get_current_datetime()]
        );
        $records = $stmt->fetchAll();
        $prescriptions = [];

        foreach ($records as $row) {
            $prescription = self::object_builder_from_row($row);
            $prescriptions[] = $prescription;
        }
        
        return $prescriptions;
    }

    public function get_drug_administrations(array $prescriptions): array {
        foreach ($prescriptions as $prescription) {
            $stmt = self::execute("", []
            );    
        }
        // todo: find a way to sort whole list after grubbing each sub-list using each id_prescription(s)
    }

    public function drug_already_administered_once($drug_id): bool {
        $stmt = self::execute(" SELECT 1 
                                FROM drug_administrations 
                                WHERE prescription_id = :prescription_id 
                                    AND drug_id = :drug_id", 
            ["prescription_id" => $this->id, "drug_id" => $drug_id]
        );
        $row = $stmt->fetch();
        return $row !== false;
    }

    public static function get_by_id(mixed $id): Prescription|false {
        $prescription = false;
        $stmt = self::execute("SELECT * FROM prescriptions WHERE id = :id", ["id" => $id]);
        $row = $stmt->fetch();
        if ($row !== false) {
            $prescription = self::object_builder_from_row($row);
        }
        return $prescription;
    }

    private static function object_builder_from_row(array $row) : Prescription {
        return new Prescription(
            (int) $row["id"],
            Stay::get_by_id($row["stay_id"]),
            Employee::get_by_id($row["physician_id"]),
            $row["start_date"],
            $row["nurse_id"] !== null ? Employee::get_by_id($row["nurse_id"]) : null,
            $row["is_validated"] ?? null
        );
    }  
}