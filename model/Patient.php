<?php
declare(strict_types=1);
require_once "framework/Model.php";

class Patient extends Model {
    public function __construct (
        private ?int $id,
        private string $national_registry_number,
        private string $last_name,
        private string $first_name,
        private DateTime $birth_date,
        private ?DateTime $death_date,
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

    public function get_birth_date(): DateTime {
        return $this->birth_date;
    }

    public function get_death_date(): ?DateTime {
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
            DateTime::createFromFormat("Y-m-d", $row["birth_date"]), // source: https://www.php.net/manual/en/datetime.createfromformat.php
            DateTime::createFromFormat("Y-m-d", $row["death_date"]) ?? null,
            (bool) $row["is_allergic"],
            $row["picture_path"] ?? null
        );
    }  
}

?>