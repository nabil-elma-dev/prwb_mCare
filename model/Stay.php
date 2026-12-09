<?php 

declare(strict_types=1);

require_once "framework/Model.php";
require_once "utils/AppTime.php";
require_once "Patient.php";
require_once "Bed.php";
require_once "Room.php";

class Stay extends Model{

    public function __construct(
        private ?int $id,
        private string $admission_date,
        private string $planned_discharge_date,
        private ?string $actual_discharge_date,
        private int $patient_id,
        private int $service_id,
        private ?int $bed_id
    )
    {
    }    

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

    public function has_actual_discharge_date(): bool {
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

    public function has_bed(): bool {
        return $this->bed_id !== null;
    }


    // Method taken from Stay model (EL MAHFOUDI Nabil)
    public function get_discharge_date(): string {
        return $this->actual_discharge_date ?? $this->planned_discharge_date;
    }

    // Method taken from Stay model (EL MAHFOUDI Nabil)
    public function current_date_in_range(): bool {   
        $current_date = date("Y-m-d", strtotime(AppTime::get_current_datetime()));
        return $current_date >= $this->admission_date && $current_date <= $this->get_discharge_date();
    }

    // Method taken from Stay model (EL MAHFOUDI Nabil)
    public function it_is_tomorrow(): bool {
        $current_date = date("Y-m-d", strtotime(AppTime::get_current_datetime()));
        return (int) round((strtotime($this->admission_date) - strtotime($current_date)) / 86400) === 1;
    }

    // Method taken from Stay model (EL MAHFOUDI Nabil)
    public function it_is_in_the_past(): bool {
        $current_date = date("Y-m-d", strtotime(AppTime::get_current_datetime())); 
        return $current_date > ($this->get_discharge_date());
    }

}