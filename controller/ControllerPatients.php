<?php

declare(strict_types=1);

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/View.php";
require_once "model/Employee.php";
require_once "model/Stay.php";

class ControllerPatients extends Controller
{

    public function index(): void
    {
        $user = $this->get_user_id_or_redirect();
        $employee = Employee::get_by_id($user);
        $stays = [];

        if ($employee !== false && !$employee->is_active()) {
            $this->logout();
        }

        if ($employee->has_service()){
            $current_date = AppTime::get_current_datetime();
            $today = explode(" ", $current_date)[0];
            $delai = (int) Configuration::get("my_patients_upcoming_hours");
            
            // Using DateTime() instead of date()
            $new_date = new DateTime($current_date);
            $new_date->modify("+" . $delai . " hours");
            $until = $new_date->format("Y-m-d H:i:s");

            $stays = Stay::get_current_and_upcoming($employee->get_service_id(), $today, $until);
        }

        (new View("patients"))->show(["user" => $employee, "stays" => $stays]);

    }

}

?>