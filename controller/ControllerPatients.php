<?php

declare(strict_types=1);

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/View.php";
require_once "model/Employee.php";

class ControllerPatients extends Controller
{

    public function index(): void
    {
        $user = $this->get_user_id_or_redirect();
        $employee = Employee::get_by_id($user);

        if ($employee !== null && !$employee->is_active()) {
            $this->logout();
        }
        (new View("patients"))->show([
            "user" => $employee,
        ]);
    }
}

?>