<?php
declare(strict_types=1);
require_once "framework/Model.php";
require_once "utils/AppTime.php";
require_once "Drug_prescription.php";
require_once "Stay.php";
require_once "Employee.php";
require_once "model/Drug.php";


class Prescription extends Model {
    public function __construct(
        private ?int $id,
        private int $stay_id,
        private int $physician_id,
        private string $start_date,
        private ?int $nurse_id = null,
        private ?bool $is_validated = null,
        private array $drug_ids =[],
        private array $drugs = [],
        private string $end_date = ""
    ) {
    }

    public function get_id(): mixed {
        return $this->id;
    }

    public function get_stay(): Stay {
        return Stay::get_by_id($this->stay_id);
    }

    public function get_nurse(): ?Employee {
        return $this->nurse_id!== null ? Employee::get_by_id($this->nurse_id) : null;
    }


    public function nurse_exists(): bool {
        return $this->nurse_id !== null;
    }

    public function get_physician(): Employee {
        return Employee::get_by_id($this->physician_id);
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

    public function any_drug_already_administered_once(): bool {
        $stmt = self::execute(" SELECT 1 
                                FROM drug_administrations 
                                WHERE prescription_id = :prescription_id 
                                    AND employee_id IS NOT NULL",
            ["prescription_id" => $this->id]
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
            (int) $row["stay_id"],
            (int) $row["physician_id"],
            $row["start_date"],
            $row["nurse_id"] !== null ? $row["nurse_id"] : null,
            $row["is_validated"] ?? null
        );
    }
    public function set_end_date(string $end_date): void{
                $this->end_date = $end_date;
    }

    public function set_drug_ids(array $drug_ids): void{
        $this -> drug_ids = $drug_ids;
    }
    public function set_drugs(array $drugs): void {
        $this->drugs = $drugs;
    }

    private static function is_valide_date_format(string $date): bool {
        $formt_de_date_attendu = DateTime::createFromFormat("Y-m-d", $date);
        return $formt_de_date_attendu !== false && $formt_de_date_attendu->format("Y-m-d") === $date;
    }

    public function validate(): array {
        $errors = [];
        $stay = $this->get_stay();

        // verif format
        $start_format_ok = self::is_valide_date_format($this->start_date);
        $end_format_ok = self::is_valide_date_format($this->end_date);

        if($this->start_date === "") {
            $errors["start_date"][] = "Start date is required";
        }elseif (!$start_format_ok) {
            $errors["start_date"][] = "start date is not valid";
        }elseif ($this->start_date < $stay->get_admission_date()) {
            $errors["start_date"][] = "start date must be on or after the admission date.";
        }




        if( $this->end_date === ""){
            $errors["end_date"][] = "End date is required";
        }elseif (!$end_format_ok) {
           $errors["end_date"][] = "End date is not valid";
        }elseif ($this->end_date > $stay->get_planned_discharge_date()){
            $errors["end_date"][] ="End date must be on or before the planned discharge date.";
        }elseif ($start_format_ok && $this->end_date < $this->start_date) {
            $errors["end_date"][] = "End date must be on or after start date.";
        }




        $date_ok = $start_format_ok && $end_format_ok;

        // validation drugs
        if(count($this->drug_ids )==0) {
            $errors["drugs"][] = "Select at least one drug";
        }elseif (count($this->drugs) !== count($this->drug_ids)) {
            $errors["drugs"][] =  "Invalide";
        }

        //verif alergie et chevauchement
         $patient = $stay->get_patient();
        foreach ($this->drugs as $drug) {

            if ($drug->is_allergenic() && $patient->is_allergic()){
                $errors["drug_" .$drug->get_id()][] = $drug->get_active_ingredient() . ": Cannot prescribe allergic drug to allergic patient";

            }elseif ($date_ok && self:: drug_overlap($stay->get_id(), $drug->get_id(), $this->start_date, $this->end_date)) {
                $errors["drug_" . $drug->get_id()][] = $drug->get_active_ingredient() . ": This drug is already prescribed for time period ";
            }
        }


        return $errors;
    }

    public function drug_overlap( int $stay_id, int $drug_id, string $start_date, string $end_date  ): bool {
        // Select *
        // FROM  drug presc  et presc JOIN
        //where   ->compare variable
        $query = self::execute("SELECT *
                        FROM prescriptions
                        join drug_prescriptions     
                        on prescriptions.id = drug_prescriptions.prescription_id
                        WHERE stay_id =:stay_id
                        AND drug_id = :drug_id
                        AND start_date <= :end_date
                        AND end_date >= :start_date",
        ["stay_id" => $stay_id, "drug_id" => $drug_id, "start_date" => $start_date, "end_date" => $end_date]
        );

        $nb_lignes = $query->rowCount();



        return  $nb_lignes > 0 ;
    }

    public function persist(): void {
        //Insert into presc
        //Values -> start, stay, phys

        self::execute("INSERT INTO prescriptions(stay_id,physician_id,start_date) 
                VALUES(:stay_id,:physician_id,:start_date)",
            ["stay_id" => $this->stay_id,"physician_id" => $this->physician_id,"start_date" => $this->start_date]
        );


        // Aussi ecrire dans la table drug prescr
        //insert insto drug pres
        // Value -> drug id , pres_id , end

            //recup l'id fraichement creé
            $this->id = self::last_insert_id();

            foreach($this->drugs as $drug){
            self::execute("INSERT INTO drug_prescriptions(drug_id, prescription_id, end_date )
            VALUES(:drug_id,:prescription_id,:end_date)",
                ["drug_id" => $drug->get_id(), "prescription_id" => $this->id, "end_date" => $this->end_date]
            );

            //creation de drug admnistration pour le drug actuell de la boucle
                //1er creneau strictment apres apptime now
            $this->generate_planned_administrations($drug);
        }

    }

    private function generate_planned_administrations(Drug $drug): void {
        $now = AppTime::get_current_datetime();
        $nb_times_per_day = $drug->get_times_per_day();
        $creneaux = Configuration::get("dose_slot_times_" . $nb_times_per_day, [] );

        $jour_actuel = $this->start_date;
        $fin = $this->end_date;

        while ($jour_actuel <= $fin) {
            foreach ($creneaux as $creneau) {
                //creation du format correct de date afin de comprer
                //ex 2026-11-16 08:00:00
                $slot = $jour_actuel . " " .$creneau;

                //administration drug peut etre crée slmt apres now
                if($slot > $now){
                    //Insert into drug_admin
                    //values drug id, employe id =null, administrate at , presc id, qty=0, memo =null
                    self::execute(
                    "Insert into drug_administrations( drug_id, employee_id, administered_at, prescription_id, quantity, memo)
                         values(:drug_id, NULL, :administered_at, :prescription_id, 0, NULL)",
                        ["drug_id" => $drug->get_id(), "administered_at" => $slot, "prescription_id" => $this->id]);
                }
            }

            //passer au prochain jour jusqu'a la fin du while
            $jour_actuel= date("Y-m-d", strtotime($jour_actuel . "+1 day"));
        }
    }
    public function delete(): void{
        //Delete from drug admin, drug presc, presciption
        self::execute("DELETE FROM drug_administrations  WHERE prescription_id = :id",["id"=>$this->id]);
        self::execute("DELETE FROM drug_prescriptions WHERE prescription_id = :id",["id"=>$this->id]);
       self::execute("DELETE FROM prescriptions WHERE id = :id",["id"=>$this->id]);
    }

}