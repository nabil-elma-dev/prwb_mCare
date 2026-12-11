<?php
declare(strict_types=1);
require_once "framework/Model.php";
require_once "utils/AppTime.php";
require_once "Drug.php";
require_once "Employee.php";
require_once "Prescription.php";


class Drug_prescription extends Model {
    public function __construct(
        private ?int $id,
        private Drug $drug,
        private ?Employee $employee,
        private string $administered_at,
        private Prescription $prescription,
        private int $quantity = 0,
        private ?string $memo 
    ) {}

    public function get_id(): mixed {
        return $this->id;
    }

    public function get_drug(): Drug {
        return $this->drug;
    }

    public function get_employee(): ?Employee {
        return $this->employee;
    }

    public function get_administered_at(): string {
        return $this->administered_at;
    }

    public function get_Prescription(): Prescription {
        return $this->prescription;
    }

    public function get_quantity(): mixed {
        return $this->quantity;
    }

    public function get_memo(): ?string {
        return $this->memo;
    }

    public static function get_by_id(mixed $id): Drug_prescription|false {
        $drug_prescription = false;
        $stmt = self::execute("SELECT * FROM Drug_prescription WHERE id = :id", ["id" => $id]);
        $row = $stmt->fetch();
        if ($row !== false) {
            $drug_prescription = self::object_builder_from_row($row);
        }
        return $drug_prescription;
    }

    private static function object_builder_from_row(array $row) : Drug_prescription {
        return new Drug_prescription(
            (int) $row["id"],
            Drug::get_by_id($row["drug_id"]),
            $row["employee_id"] !== null ? Employee::get_by_id($row["employee_id"]) : null,
            $row["administered_at"],
            $row["prescription_id"] !== null ? Prescription::get_by_id($row["prescription_id"]) : null,
            (int) $row["quantity"] = 0,
            $row["memo"] ?? null
        );
    }  
}
?>