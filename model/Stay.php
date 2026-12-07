<?php

declare(strict_types=1);
require_once "framework/Model.php";
require_once "Prescription.php";
require_once "utils/AppTime.php";
require_once "Patient.php";
require_once "Bed.php";
require_once "Room.php";

class Stay extends Model {
    
    public function __construct (
        private ?int $id,
        private string $admission_date,
        private string $planned_discharge_date,
        private ?string $actual_discharge_date,
        private int $patient_id,
        private int $service_id,
        private ?int $bed_id
    ) {}

    public function get_id(): mixed {
        return $this->id;
    }

    public function get_admission_date(): string {
        return $this->admission_date;
    }

    public function get_planned_discharge_date(): string {
        return $this->planned_discharge_date;
    }

    public function get_actual_discharge_date(): ?string {
        return $this->actual_discharge_date;
    }

    public function get_discharge_date(): string {
        return $this->actual_discharge_date ?? $this->planned_discharge_date;
    }

    public function actual_discharge_date_set(): bool {
        return $this->actual_discharge_date !== null;
    }

    public function get_patient_id(): int {
        return $this->patient_id;
    }

    public function get_service_id(): int {
        return $this->service_id;
    }

    public function get_bed_id(): ?int {
        return $this->bed_id;
    }

    public function bed_assigned(): bool {
        return $this->bed_id !== null;
    }

    public function current_date_in_range(): bool {
        /*
            The initial version calculated $current_date as follows:

                $app_now = AppTime::get_current_datetime();
                $current_date = explode(" ", $app_now)[0];


            However, I tried to find another way to achieve the same result.
            I discovered the PHP date() function but initially didn't use strtotime(), which resulted in unexpected behaviour.

            After asking ChatGPT why the new version wasn't working, I learned about strtotime(), which converts a date/time string into a Unix timestamp.
            After running a few tests, I confirmed that the behaviour of open_stay view is the same as in the initial version using explode().

            If any issues arise in the future, I will revert to the original explode() implementation in this method, 
            as well as in "it_is_tomorrow" and "it_is_in_the_past".
        */ 
        $current_date = date("Y-m-d", strtotime(AppTime::get_current_datetime()));
        return $current_date >= $this->admission_date && $current_date <= $this->get_discharge_date();
    }

    // source: https://notesontech.com/php-calculate-days-between-dates/
    public function it_is_tomorrow(): bool {
        $current_date = date("Y-m-d", strtotime(AppTime::get_current_datetime()));
        return (int) round((strtotime($this->admission_date) - strtotime($current_date)) / 86400) === 1;
    }

    public function it_is_in_the_past(): bool {
        $current_date = date("Y-m-d", strtotime(AppTime::get_current_datetime())); 
        return $current_date > ($this->get_discharge_date());
    }

    public function get_current_prescriptions(): array {
        return Prescription::get_current_prescriptions_by_stay_id($this->id);
    }

    public function exist_current_prescriptions(): bool {
        return count($this->get_current_prescriptions()) > 0; 
    }

    public function get_patient(): Patient {
        return Patient::get_by_id($this->patient_id);
    }

    public function get_bed(): Bed | false {
        return $this->bed_id !== null ? Bed::get_by_id($this->bed_id) : false;
    }

    public function get_room(): Room | false {
        $bed = $this->get_bed();
        return $bed !== false ? $bed->get_room() : false;
    }

    // made static because this operation does not involve a specific "stay" object
    public static function patient_and_employee_share_a_service(int $patient_id, int $service_id) : bool {
        $stmt = self::execute("SELECT 1 FROM stays WHERE patient_id = :patient_id AND service_id = :service_id", 
        ["patient_id" => $patient_id, "service_id" => $service_id]);
        $row = $stmt->fetch(); 
        return $row !== false;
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
            $row["admission_date"], // source: https://www.php.net/manual/en/datetime.createfromformat.php
            $row["planned_discharge_date"],
            $row["actual_discharge_date"] ?? null,
            (int) $row["patient_id"],
            (int) $row["service_id"],
            (int) $row["bed_id"] ?? null 
        );
    }
}


?>