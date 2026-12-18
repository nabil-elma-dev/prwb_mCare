<?php

declare(strict_types=1);

require_once "framework/Model.php";
require_once "framework/Authenticatable.php";
require_once "Service.php";



class Employee extends Model implements Authenticatable {

    public function __construct(
        private ?int $id,
        private string $last_name,
        private string $first_name,
        private string $email,
        private string $hashed_password,
        private string $birth_date,
        private bool $is_active,
        private string $role,
        private ?Service $service,
        private ?string $picture_path = null
    ) {
    }

    public function get_service_name(): string {
        $service = $this->get_service();;
        return $service !== false ? $service->get_name() : "";
    }
    public function get_id(): mixed {
        return $this->id;
    }

    public function get_last_name(): string {
        return $this->last_name;
    }

    public function get_first_name(): string {
        return $this->first_name;
    }

    public function get_email(): string {
        return $this->email;
    }

    public function is_active(): bool {
        return $this->is_active;
    }

    public function get_role(): string {
        return $this->role;
    }

    public function is_nurse(): bool {
        return $this->role === "NURSE";
    }

    public function is_physician(): bool {
        return $this->role === "PHYSICIAN";
    }

    public function is_admin(): bool {
        return $this->role === "ADMIN";
    }


    public function get_service(): ?Service {
        return $this->service;
    }
    
    public function has_service(): bool {
        return $this->service !== null;
    }

    public function get_picture_path(): ?string {
        return $this->picture_path;
    }

    public function has_picture(): bool {
        return $this->picture_path !== null && $this->picture_path !== "";
    }

    public static function get_by_id(mixed $id): Employee|false {
        $employee = false;
        $stmt = self::execute("SELECT * FROM employees WHERE id = :id", ["id" => $id]);
        $row = $stmt->fetch();
        if ($row !== false) {
            $employee = self::from_row($row);
        }
        return $employee;
    }

    public static function get_by_email(string $email): Employee|false {
        $employee = false;
        $stmt = self::execute("SELECT * FROM employees WHERE email = :email", ["email" => $email]);
        $row = $stmt->fetch();
        if ($row !== false) {
            $employee = self::from_row($row);
        }
        return $employee;
    }

    public static function validate_login(string $email, string $password): array {
        $errors = [];
        if (mb_strlen($email) === 0) {
            $errors["email"][] = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"][] = "Email is not valid.";
        }
        if (mb_strlen($password) === 0) {
            $errors["password"][] = "Password is required.";
        }
        if ($errors === []) {
            $employee = self::get_by_email($email);
            if ($employee === false) {
                $errors["email"][] = "Can't find an account with this email.";
            } elseif (!$employee->is_active()) {
                $errors["email"][] = "This account is inactive.";
            } elseif (!password_verify($password, $employee->hashed_password)) {
                $errors["password"][] = "Wrong password. Please try again.";
            }
        }
        return $errors;
    }

    public function provides_service(int $service_id): bool {
        $stmt = self::execute("SELECT 1 FROM employees WHERE id = :employee_id AND service_id = :service_id", 
            ["employee_id" => $this->id, "service_id" => $service_id]);
        $row = $stmt->fetch();
        return $row !== false;
    }

    private static function from_row(array $row): Employee {
        return new Employee(
            (int) $row["id"],
            $row["last_name"],
            $row["first_name"],
            $row["email"],
            $row["password"],
            $row["birth_date"],
            (bool) $row["is_active"],
            $row["role"],
            $row["service_id"] !== null ?
                Service::get_by_id($row["service_id"])
                : null,
            $row["picture_path"] ?? null
        );
    }
}
