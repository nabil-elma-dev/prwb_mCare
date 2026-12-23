<?php

declare(strict_types=1);

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/View.php";
require_once "model/Employee.php";
require_once "model/Stay.php";
require_once "framework/Tools.php";

class ControllerPatients extends Controller
{

    public function index(): void
    {
        $user_id = $this->get_user_id_or_redirect();
        $employee = Employee::get_by_id($user_id);
        $stays = [];

        if ($employee !== false && !$employee->is_active()) {
            $this->logout();
        }

        if ($employee->has_service()) {
            $current_date = AppTime::get_current_datetime();
            $today = explode(" ", $current_date)[0];
            $delai = (int) Configuration::get("my_patients_upcoming_hours");

            // Using DateTime() instead of date()
            $new_date = new DateTime($current_date);
            $new_date->modify("+" . $delai . " hours");
            $until = $new_date->format("Y-m-d H:i:s");

            $stays = Stay::get_current_and_upcoming($employee->get_service_id(), $today, $until);

            $late = [];
            $due = [];
            $nothing = [];

            foreach ($stays as $stay){
                $order_level = $stay->get_priority();
                if ($order_level === 1){
                    $late [] = $stay;
                }elseif ($order_level === 2){
                    $due [] = $stay;
                }else{
                    $nothing [] = $stay;
                }
            }

            $stays = array_merge($late, $due, $nothing);
        }else{
            $this->redirect("main","index");
        }

        (new View("patients"))->show(["user" => $employee, "stays" => $stays]);
    }

    public function photo(): void
    {
        
        $user_id = $this->get_user_id_or_redirect();
        $employee = Employee::get_by_id($user_id);

        $patient_id = isset($_GET["param1"]) && $_GET["param1"] !== "" ? (int) $_GET["param1"] : 0;
        $patient = Patient::get_by_id($patient_id);

        if ($patient === false || !$patient->has_picture()){
            Tools::abort("Not found", 404);
        }

        if (Stay::patient_has_stay($patient_id)){
            if (!$employee->has_service()){
                $this->redirect("main", "index");
            }elseif (!Stay::patient_has_stay_in_service($patient_id, $employee->get_service_id())) {
                $this->redirect("patients", "index");
            }
        }

        $path_file = (string) $patient->get_picture_path();
        $thumb = isset($_GET["param2"]) && $_GET["param2"] === "thumb";
        $info_path = pathinfo($path_file);

        if ($thumb){
            $path_file = $info_path["dirname"] . "/" . $info_path["filename"] . "_thumbnail." . $info_path["extension"];
        }
        if (!is_file($path_file)){
            Tools::abort("Not found", 404);
        }
        header("Content-Type: image/jpeg");
        header("Cache-Control: private, max-age=0, must-revalidate");
        header("Content-Length: " . (string) filesize($path_file));
        readfile($path_file);
        die();
    }
}
