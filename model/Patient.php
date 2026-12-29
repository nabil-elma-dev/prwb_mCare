<?php
declare(strict_types=1);
require_once "framework/Model.php";

class Patient extends Model {
    public function __construct (

        private ?int $id,
        private string $national_registry_number,
        private string $last_name,
        private string $first_name,
        private string $birth_date,
        private ?string $death_date,
        private bool $is_allergic,
        private ?string $picture_path = null

    ) {}

    public function get_id(): mixed {
        return $this->id;
    }

    public function get_niss(): string {
        return $this->national_registry_number;
    }

    public function get_last_name(): string {
        return $this->last_name;
    }

    public function get_first_name(): string {
        return $this->first_name;
    }

    public function get_birth_date(): string {
        return $this->birth_date;
    }

    public function get_death_date(): ?string {
        return $this->death_date;
    }

    public function is_still_alive(): bool {
        return $this->death_date === null;
    }

    public function is_allergic(): bool {
        return $this->is_allergic;
    }

    public function get_picture_path(): ?string {
        return $this->picture_path;
    }

    public function has_picture(): bool {
        return $this->picture_path !== null && $this->picture_path !== "";
    }

    public static function get_by_id(mixed $id): Patient|false {
        $patient = false;
        $stmt = self::execute("SELECT * FROM patients WHERE id = :id", ["id" => $id]);
        $row = $stmt->fetch();
        if ($row !== false) {
            $patient = self::object_builder_from_row($row);
        }
        return $patient;
    }

    private static function object_builder_from_row(array $row) : Patient {
        return new Patient(
            (int) $row["id"],
            $row["national_registry_number"],
            $row["last_name"],
            $row["first_name"],
            $row["birth_date"], // source: https://www.php.net/manual/en/datetime.createfromformat.php
            $row["death_date"] ?? null,
            (bool) $row["is_allergic"],
            $row["picture_path"] ?? null
        );
    }

    private static function niss_exists(string $niss): bool
    {

       $query =self::execute(
           "SELECT 1 FROM patients
             WHERE national_registry_number = :niss", ["niss" => $niss]);

       return $query->rowCount() === 1 ;

    }
    private static function is_valide_date_format(string $date): bool {
        $formt_de_date_attendu = DateTime::createFromFormat("d-m-Y", $date);
        return $formt_de_date_attendu !== false && $formt_de_date_attendu->format("Y-m-d") === $date;
    }
    private function validate(): array
    {
        $errors = [];
        $niss_lengh = (int) Configuration::get("niss_length");
        $niss_pattern = "/" .Configuration::get("niss_digits_pattern") ."/";
        $max_length_varchar = Configuration::get("varchar_max_length");
        $date_format_ok = self::is_valide_date_format($this->birth_date);


        //niss
        // longuuer, format, unicité
        if(strlen($this->national_registry_number) !== $niss_lengh) {
            $errors["niss"][]= "niss must contain 11 digits long";
        }elseif(!preg_match($niss_pattern, $this-> national_registry_number)){

            $errors["niss"][] = "niss format is incorect";
        }elseif (self::niss_exists($this-> national_registry_number)) {
            $errors["niss"][] = "this niss already exists";
        }

        //name and last name
        //pas contrainte longuer min dans metier?
        //verif vide seulment

        if($this->first_name === "" ) {
            $errors["first_name"][] = "First name is  required";
        }
        if ($this->last_name === "" ) {
            $errors["last_name"][]= "Last name is  required";
        }
        //birhdat
        //vide, fomart
        if (  $this->birth_date === "" ){
            $errors["birth_date"][]= "Birth date is  required";

            }elseif ($date_format_ok){
                    $errors["birth_date"][]= "date format is incorect";

            }

       // birth date match niss
        //match et comparer chaque element de dtae
        //day et month facile
        //year difficle car regex isoler "98 -1998"
        //rajouter manuelmeent 19 ou 20 ?

        $date_niss_no_error= !isset($errors["niss"]) && !isset($errors["birth_date"]);
        $birt_to_time_format = strtotime($this->birth_date);

        if($date_niss_no_error){
            if (substr($this->national_registry_number, 0, 6)
                !== date("ymd", $birt_to_time_format)) {
                $errors["niss"][]= "niss must match birth date ";
            }
        }



       //verif format photo



        return $errors;

    }
    public  function persist(): array {
        $errors = $this->validate();
        if (!empty($errors)) {
            return $errors;
        }


        //Insert into patients
        //values -> niss, lastname, fistnam, birthdate, death =null, is_allergic, picturepath
        //
        self:: execute(
            "INSERT INTO patients ( national_registry_number, last_name, first_name, birth_date, death_date, is_allergic, picture_path) 
                values(:national_registry_number,:last_name, :first_name, :birth_date, :death_date, :is_allergic, :picture_path)",
                      ["national_registry_number" => $this->national_registry_number, "last_name" => $this->last_name,
                          "first_name"=>$this->first_name, "birth_date"=>$this->birth_date, "death_date"=>$this->death_date,
                      "is_allergic"=>$this->is_allergic, "picture_path"=>$this->picture_path] );

        return $errors;
    }

    public function has_stay(): bool {
        $stmt = self::execute("SELECT * FROM stays WHERE patient_id = :patient_id", ["patient_id" => $this->get_id()]);
        $row = $stmt->fetch();
        return $row !== false;
    }

    public function has_stay_in_service(int $service_id): bool {
            $stmt = self::execute("SELECT * FROM stays WHERE patient_id = :patient_id AND service_id = :service_id"
            ,["patient_id" => $this->get_id(), "service_id" => $service_id]);
            $row = $stmt->fetch();

        return $row !== false;
    }
}

?>