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
        $user = $this->load_user();

        if ($user !== null && !$user->is_active()) {
            $this->logout();
        }
        (new View("patients"))->show([
            "user" => $user,
        ]);
    }

    public function load_user(): ?Employee {
        $user = null;
        if ($this->user_logged()){
            $employee = Employee::get_by_id((int) $this ->get_user_id());
            if ($employee !== false){
                $user = $employee;
            }
        }
        return $user;
    }
}

?>