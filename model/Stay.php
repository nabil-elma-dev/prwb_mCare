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

    public function get_status(){
        return $this->it_is_tomorrow() ? "Upcoming" : "Current";
    }

    public function get_patient(): Patient {
        return Patient::get_by_id($this->patient_id);
    }

    public function get_bed(): Bed | false{
        return $this->bed_id !== null ? Bed::get_by_id($this->bed_id) : false;
    }

    public function get_room(): Room | false{
        $bed = $this->get_bed();
        return $bed !== false ? $bed->get_room() : false;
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

    // Adapted from Drug_administrations::beyond_late_grace_hours() (EL MAHFOUDI Nabil)
    public function has_late_medication(): bool {
        $time = $this->get_first_pending_time();

        if ($time !== null){
            $gap = (strtotime(AppTime::get_current_datetime()) - strtotime($time)) / Configuration::get("seconds_in_an_hour");
            $result = $gap > Configuration::get("late_grace_hours");
        }else{
            $result = false;
        }

        return $result;
    }

    // Adapted from Drug_administrations::in_late_grace_hours() (EL MAHFOUDI Nabil)
    public function has_due_medication(): bool {
        $time = $this->get_first_pending_time();

        if ($time !== null){
            $gap = (strtotime(AppTime::get_current_datetime()) - strtotime($time)) / Configuration::get("seconds_in_an_hour");
            $result = $gap <= Configuration::get("late_grace_hours") && $gap >= 0;
        }else{
            $result = false;
        }

        return $result;
    }


    private static function from_row(array $row): Stay {
        return new Stay(
            (int) $row["id"],
            $row["admission_date"],
            $row["planned_discharge_date"],
            $row["actual_discharge_date"] ?? null,
            (int) $row["patient_id"],
            (int) $row["service_id"],
            (int) $row["bed_id"] ?? null
        );
    }

    public static function get_current_and_upcoming(int $service_id, string $today, string $until): array {
        $stay = [];

        $stmt = self::execute("SELECT id, admission_date, planned_discharge_date, actual_discharge_date, patient_id, service_id, bed_id
        FROM stays WHERE service_id = :service_id AND admission_date <= :until 
        AND COALESCE(actual_discharge_date, planned_discharge_date) >= :today", 
        ["service_id" => $service_id, "today" => $today, "until" => $until]);

        foreach ($stmt->fetchAll() as $row){
            $stay[] = self::from_row($row);
        }
        return $stay;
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

    public static function patient_has_stay(int $patient_id): bool {
        $stmt = self::execute("SELECT * FROM stays WHERE patient_id = :patient_id", ["patient_id" => $patient_id]);
        $row = $stmt->fetch();
        return $row !== false;
    }

    public static function patient_has_stay_in_service(int $patient_id, int $service_id): bool {
            $stmt = self::execute("SELECT * FROM stays WHERE patient_id = :patient_id AND service_id = :service_id"
            ,["patient_id" => $patient_id, "service_id" => $service_id]);
            $row = $stmt->fetch();

        return $row !== false;
    }

}