<?php
declare(strict_types=1);
require_once "framework/Model.php";
require_once "framework/Configuration.php";
require_once "utils/AppTime.php";
require_once "Drug.php";
require_once "Employee.php";
require_once "Prescription.php";

class Drug_administration extends Model {
    public function __construct(
        private ?int $id,
        private Drug $drug,
        private ?Employee $employee,
        private string $administered_at,
        private Prescription $prescription,
        private ?string $memo,
        private int $quantity = 0,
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

    public function get_prescription(): Prescription {
        return $this->prescription;
    }

    // probably will never be called, might delete this method in a future commit
    public function get_stay(): Stay {
        return $this->prescription->get_stay();
    }

    public function get_quantity(): mixed {
        return $this->quantity;
    }

    public function get_memo(): ?string {
        return $this->memo;
    }

    public function set_employee(Employee $employee_in_charge): void {
        if ($employee_in_charge->is_nurse()) {
            $this->employee = $employee_in_charge;
        }
    }


    public function set_memo(string $memo): void {
        $this->memo = $memo;
    }

    private function get_interval_in_hours() : float { // casting the result to int would return an imprecise interval
        $app_now = AppTime::get_current_datetime();
        return (strtotime($app_now) - strtotime($this->get_administered_at())) / Configuration::get("seconds_in_an_hour");
    }

    public function in_late_grace_hours() : bool {
        return $this->get_interval_in_hours() > 0 && $this->get_interval_in_hours() <= Configuration::get("late_grace_hours");
    }

    public function beyond_late_grace_hours() : bool {
        return $this->get_interval_in_hours() > Configuration::get("late_grace_hours");
    }

    public function administration_for_later() : bool {
        return $this->get_interval_in_hours() < 0;
    }

    public function validate_administration(): array {
        $errors = [];
        if ($this->quantity > $this->drug->get_dose_per_administration()) {
            $errors[] = "Quantity exceeds required dose per administration";
        }
        if ($this->quantity < 0) {
            $errors[] = "Quantity must be strictly positive.";
        }
        if (($this->memo === null || $this->memo === "") && $this->quantity < $this->drug->get_dose_per_administration()) {
            $errors[] = "Memo is required when quantity is less than the prescribed dose";
        }
        return $errors;
    }

    public function persist() : array {
        $errors = $this->validate_administration();
        if ($errors !== []) {
            return $errors;
        }
        if (self::get_by_id($this->id) !== false) {
            self::execute(" UPDATE drug_administrations 
                            SET drug_id = :drug_id,
                                employee_id = :employee_id,
                                administered_at = :administered_at,
                                prescription_id = :prescription_id,
                                quantity = :quantity,
                                memo = :memo
                            WHERE id = :id", 
                            [   "drug_id" => $this->drug->get_id(),
                                "employee_id" => $this->employee->get_id(),
                                "administered_at" => $this->administered_at,
                                "prescription_id" => $this->prescription->get_id(),
                                "quantity" => $this->quantity,
                                "memo" => $this->memo,
                                "id" => $this->id       
                            ]);
        }
        return [];
    }

    
    public static function get_by_id(mixed $id): Drug_administration|false {
        $drug_administration = false;
        $stmt = self::execute("SELECT * FROM drug_administrations WHERE id = :id", ["id" => $id]);
        $row = $stmt->fetch();
        if ($row !== false) {
            $drug_administration = self::object_builder_from_row($row);
        }
        return $drug_administration;
    }

    private static function object_builder_from_row(array $row) : Drug_administration {
        return new Drug_administration(
            (int) $row["id"],
            Drug::get_by_id($row["drug_id"]),
            $row["employee_id"] !== null ? Employee::get_by_id($row["employee_id"]) : null,
            $row["administered_at"],
            $row["prescription_id"] !== null ? Prescription::get_by_id($row["prescription_id"]) : null,
            $row["memo"] ?? null,
            (int) $row["quantity"],
        );
    }  
}
?>