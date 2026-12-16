<?php
declare(strict_types=1);
require_once "framework/Model.php";
require_once "utils/AppTime.php";
require_once "Drug_prescription.php";

class Prescription extends Model {
    public function __construct(
        private ?int $id,
        private int $stay_id,
        private int $physician_id,
        private string $start_date,
        private ?int $nurse_id = null,
        private ?bool $is_validated = null
    ) {
    }

    public function get_id(): mixed {
        return $this->id;
    }

    public function stay_id(): int {
        return $this->stay_id;
    }

    public function get_nurse_id(): int {
        return $this->nurse_id;
    }


    public function nurse_exists(): bool {
        return $this->nurse_id !== null;
    }

    public function get_physician_id(): int {
        return $this->physician_id;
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

    public static function get_by_id(mixed $id): Prescription|false {
        $prescription = false;
        $stmt = self::execute("SELECT * FROM prescriptions WHERE id = :id", ["id" => $id]);
        $row = $stmt->fetch();
        if ($row !== false) {
            $prescription = self::object_builder_from_row($row);
        }
        return $prescription;
    }
    
    public static function get_current_prescriptions_by_stay_id(int $stay_id): array {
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

    private static function object_builder_from_row(array $row) : Prescription {
        return new Prescription(
            (int) $row["id"],
            $row["stay_id"],
            $row["physician_id"],
            $row["start_date"],
            $row["nurse_id"] ?? null,
            $row["is_validated"] ?? null
        );
    }

    private static function is_valide_date_format(string $date): bool {
        $formt_de_date_attendu = DateTime::createFromFormat("Y-m-d", $date);
        return $formt_de_date_attendu !== false && $formt_de_date_attendu->format("Y-m-d") === $date;
    }

    public function validate(Stay $stay, string $end_date, array $drug_ids): array {
        $errors = [];

        // verif format et si vide
        if($this->start_date === "") {
            $errors["start_date"][] = "Start date is required";

        }elseif (!self::is_valide_date_format($this->start_date)) {
            $errors["start_date"][] = "start date is not valid";
        }

        if( $end_date === ""){
            $errors["end_date"][] = "End date is required";

        }elseif (!self::is_valide_date_format($end_date)) {
           $errors["end_date"][] = "End date is not valid";
        }

        //compare les dates
        if (empty($errors)) {

            // posibilité de add prescription qui comment avant
            //la date d'ajd
            if ($this->start_date < $stay->get_admission_date()) {
                $errors["start_date"][] = "start date is not valid";
            }
            if ($end_date > $stay->get_planned_discharge_date()
                || $end_date < $this->start_date) {

                $errors["end_date"][] =  "end date is not valid";
            }

        }
        $date_ok = empty($errors);

        // validation drugs
        if(count($drug_ids )==0) {
            $errors["drugs"][] = "Select at leat oone drug";
        }

        //verif alergie et chevauchement
         $patient = $stay->get_patient();
        foreach ($drug_ids as $drugs_id) {
            $drug_objet = Drug::get_by_id($drugs_id);

            if ($drug_objet->is_allergenic() && $patient->is_allergic()){
                $errors["drugs"][$drugs_id][] = "Cannot prescribe allergic drug to allergic patient";

            }elseif ($date_ok && self:: drug_overlap($stay->get_id(), $drugs_id, $this->start_date, $end_date)) {
                $errors["drugs"][$drugs_id][] = "This drug is already prescribed for time period ";
            }
        }


        return $errors;
    }

    public function drug_overlap( int $stay_id, int $drugs_id, string $start_date, string $end_date  ): bool {
        // Select *
        // FROM  drug presc  et presc JOIN
        //where   ->compare variable
        $query = self::execute("SELECT *
                        FROM prescriptions
                        join drug_prescriptions     
                        on prescriptions.id = drug_prescriptions.prescription_id
                        WHERE stay_id =:stay_id
                        AND drug_id = :drugs_id
                        AND start_date <= :end_date
                        AND end_date >= :start_date",
        ["stay_id" => $stay_id, "drugs_id" => $drugs_id, "start_date" => $start_date, "end_date" => $end_date]
        );

        $nb_lignes = $query->rowCount();



        return  $nb_lignes > 0 ;
    }
}