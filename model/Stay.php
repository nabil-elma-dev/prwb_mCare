<?php

declare(strict_types=1);
require_once "framework/Model.php";
require_once "Prescription.php";
require_once "utils/AppTime.php";
require_once "Patient.php";
require_once "Bed.php";
require_once "Room.php";
require_once "Service.php";

class Stay extends Model{

    public function __construct(
        private ?int $id,
        private string $admission_date,
        private string $planned_discharge_date,
        private ?string $actual_discharge_date,
        private Patient $patient,
        private Service $service,
        private ?Bed $bed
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

    public function get_patient(): Patient {
        return $this->patient;
    }

    public function get_service(): Service {
        return $this->service;
    }

    public function get_bed(): ?Bed {
        return $this->bed;
    }

    public function get_room(): Room | false {
        $room = $this->bed !== null ? $this->bed->get_room() : null;
        return $room !== null ? $room: false;
    }

    public function bed_assigned(): bool {
        return $this->bed !== null;
    }

    public function get_next_four_drug_administrations(): array {
        $current_date = date("Y-m-d", strtotime(AppTime::get_current_datetime()));
        $due_administrations = [];
        $stmt = self::execute(" SELECT d_a.id
                                FROM drug_administrations d_a
                                    JOIN prescriptions p ON d_a.prescription_id = p.id 
                                WHERE p.stay_id = :stay_id
                                    AND d_a.employee_id IS NULL 
                                    AND date(d_a.administered_at) >= :current_date
                                ORDER BY d_a.administered_at, d_a.drug_id 
                                LIMIT 4", // tried grabbing next_planned_limit from dev.ini with Configuration::get, but got an error message
                                [
                                    "stay_id" => $this->id,
                                    "current_date" => $current_date,
                                ]);
        $records = $stmt->fetchAll();
        
        foreach ($records as $row) {
            $due_administrations[] = Drug_administration::get_by_id($row["id"]); 
            /*
            * A static method is called to build Drug_administration objects
            * because no foreign key referencing drug_administrations.id exists.
            */        
        }
        return $due_administrations;
    }

    public function get_realized_administrations(): array {
        $realized_administrations = [];
        $stmt = self::execute(" SELECT d_a.id
                                FROM drug_administrations d_a
                                    JOIN prescriptions p ON d_a.prescription_id = p.id 
                                WHERE p.stay_id = :stay_id
                                    AND d_a.employee_id IS NOT NULL
                                ORDER BY d_a.administered_at DESC", ["stay_id" => $this->id,]);
        $records = $stmt->fetchAll();

        foreach ($records as $row) {
            $realized_administrations[] = Drug_administration::get_by_id($row["id"]); 
            /*
            * A static method is called to build Drug_administration objects
            * because no foreign key referencing drug_administrations.id exists.
            */        
        }
        return $realized_administrations;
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

    public function ended_yesterday(): bool {
        $current_date = date("Y-m-d", strtotime(AppTime::get_current_datetime()));
        return (int) round((strtotime($current_date) - strtotime($this->get_discharge_date())) / 86400) === 1;
    }

    public function get_prescriptions(): array {
        return Prescription::get_prescriptions_by_stay_id($this->id);
    }

    public function exist_prescriptions(): bool {
        return count($this->get_prescriptions()) > 0; 
    }


    public function vacate_bed_after_discharge(): void {
            self::execute("UPDATE stays SET bed_id = NULL where id = :stay_id", ["stay_id" => $this->id]);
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
    
    public function get_status(){
        return $this->it_is_tomorrow() ? "Upcoming" : "Current";
    }

    public function get_first_pending_time(): ?string {
        $today_time = AppTime::get_current_datetime();
        $today = explode(" ", $today_time)[0];

        $stmt = self::execute("SELECT min(administered_at) FROM drug_administrations da JOIN prescriptions p ON p.id = da.prescription_id 
        WHERE p.stay_id = :stay_id AND DATE(da.administered_at) = DATE(:today) AND da.employee_id IS NULL", 
        ["stay_id" => $this->get_id(), "today" => $today]
        );

        return $stmt->fetchColumn();
    }

    public function get_gap(): ?float {
        $time = $this->get_first_pending_time();

        if ($time === null){
            $gap = null;
        }else{
            $gap = (strtotime(AppTime::get_current_datetime()) - strtotime($time)) / Configuration::get("seconds_in_an_hour");
        }

        return $gap;
    }

    // Adapted from Drug_administrations::beyond_late_grace_hours() (EL MAHFOUDI Nabil)
    public function has_late_medication(): bool {
        $gap = $this->get_gap();
        return $gap !== null && $gap > Configuration::get("late_grace_hours");
    }

    // Adapted from Drug_administrations::in_late_grace_hours() (EL MAHFOUDI Nabil)
    public function has_due_medication(): bool {
        $gap = $this->get_gap();
        return $gap !== null && $gap >= 0 && $gap <= Configuration::get("late_grace_hours");
    }

    public static function get_current_and_upcoming(int $service_id, string $today, string $until): array {
        $stay = [];

        $stmt = self::execute("SELECT id, admission_date, planned_discharge_date, actual_discharge_date, patient_id, service_id, bed_id
        FROM stays WHERE service_id = :service_id AND admission_date <= :until 
        AND COALESCE(actual_discharge_date, planned_discharge_date) >= :today", 
        ["service_id" => $service_id, "today" => $today, "until" => $until]);

        foreach ($stmt->fetchAll() as $row){
            $stay[] = self::object_builder_from_row($row);
        }
        return $stay;
    }

    private static function object_builder_from_row(array $row) : Stay {
        return new Stay(
            (int) $row["id"],
            $row["admission_date"], // source: https://www.php.net/manual/en/datetime.createfromformat.php
            $row["planned_discharge_date"],
            $row["actual_discharge_date"] ?? null,
            Patient::get_by_id($row["patient_id"]),
            Service::get_by_id($row["service_id"]),
            $row["bed_id"] !== null ? Bed::get_by_id($row["bed_id"]) : null,
        );
    }

    public function get_priority(): int {
        if ($this->has_late_medication()){
            $priority_nb = 1;
        }elseif($this->has_due_medication()){
            $priority_nb = 2;
        }else{
            $priority_nb = 3;
        }
        return $priority_nb;
    }

}
?>