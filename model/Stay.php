<?php

declare(strict_types=1);
require_once "framework/Model.php";

class Stay extends Model {
    public function __construct (
        private ?int $id,
        private DateTime $admission_date,
        private DateTime $planned_discharge_date,
        private ?DateTime $actual_discharge_date,
        private int $patient_id,
        private int $service_id,
        private ?int $bed_id
    ) {}

    public function get_id(): mixed {
        return $this->id;
    }

    public function get_admission_date(): DateTime {
        return $this->admission_date;
    }

    public function get_planned_discharge_date(): DateTime {
        return $this->planned_discharge_date;
    }

    public function get_actual_discharge_date(): ?DateTime {
        return $this->actual_discharge_date;
    }

    public function is_actual_discharge_date_set(): bool {
        return $this->actual_discharge_date !== null;
    }

    public function get_patient_id(): int {
        return $this->patient_id;
    }

    public function get_service_id(): int {
        return $this->service_id;
    }

    public function get_bed_id(): int {
        return $this->bed_id;
    }

    public function bed_assigned(): bool {
        return $this->bed !== null;
    }

    public static function get_by_id(mixed $id) : Stay | false {
        $stay = false;
        $stmt = self::execute("SELECT * FROM stays WHERE id = :id", ["id" => $id]);
        $row = $stmt->fetch();
        if ($row !== false) {
            $stay = self::object_builder_from_row($row);
        }
        return $stay;
    }

    private static function object_builder_from_row(array $row) : Stay {
        return new Stay(
            (int) $row["id"],
            DateTime::createFromFormat("Y-m-d", $row["admission_date"]), // source: https://www.php.net/manual/en/datetime.createfromformat.php
            DateTime::createFromFormat("Y-m-d", $row["planned_discharge_date"]),
            DateTime::createFromFormat("Y-m-d", $row["actual_discharge_date"]) ?? null,
            (int) $row["patient_id"],
            (int) $row["service_id"],
            (int) $row["bed_id"] ?? null 
        );
    }
}


?>