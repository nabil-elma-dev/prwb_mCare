<?php

declare(strict_types=1);

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/View.php";
require_once "model/Employee.php";

class ControllerMain extends Controller {

    public function index(): void {
        $user = $this->load_user();
        if ($user !== null && !$user->is_active()) {
            $this->logout();
        }
        (new View("index"))->show([
            "user" => $user,
        ]);
    }

    public function login(): void {
        
        if ($this->user_logged()) {
            $this->redirect('main', 'index');
        }

        $errors = [];

        if (Configuration::is_dev() && isset($_POST["debug_email"])) {
            $employee = Employee::get_by_email($_POST["debug_email"]);
            if ($employee !== false && $employee->is_active()) {
                $this->log_user($employee);
            }
            $errors["_form"][] = "Debug login failed.";
        }

        $email = $_POST["email"] ?? null;
        $password = $_POST["password"] ?? null;

        if ($email !== null && $password !== null) {
            $errors = Employee::validate_login($email, $password);
            if ($errors === []) {
                $employee = Employee::get_by_email($email);
                if ($employee === false) {
                    $errors["email"][] = "Can't find an account with this email.";
                } else {
                    $this->log_user($employee);
                }
            }
        }

        (new View("login"))->show([
            "email" => $email ?? "",
            "password" => $password ?? "",
            "errors" => $errors,
            "user" => null,
        ]);
    }

    private function load_user(): ?Employee {
        $user = null;
        if ($this->user_logged()) {
            $employee = Employee::get_by_id((int) $this->get_user_id());
            if ($employee !== false) {
                $user = $employee;
            }
        } else {
            $this->redirect('main', 'login');
        }
        return $user;
    }
}
