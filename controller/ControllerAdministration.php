<?php
declare(strict_types=1);

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/View.php";
require_once "model/Employee.php";
require_once "model/Patient.php";
require_once "model/Stay.php";
require_once "model/Drug_administration.php";
require_once "utils/AppTime.php";


class ControllerAdministration extends Controller {
    public function index(): void {

    }
    public function encode() : void {
        // retrieving employee in session
        $user_id = $this->get_user_id_or_redirect();
        $user = Employee::get_by_id($user_id);

        // retrieving stay
        $stay_id = $_GET["param1"];
        $stay = Stay::get_by_id($stay_id);

        // retrieving drug_administration
        $administration_id = $_GET["param2"];
        $drug_administration = Drug_administration::get_by_id($administration_id);

        // retrieving post params
        $quantity = $_POST["quantity"] ?? 0;
        $memo = $_POST["memo"] ?? null;
        

        if ($stay === false || $drug_administration === false || !$user->is_nurse()) {
            $this->redirect("main", "index");    
        }

        
        $app_now = AppTime::get_current_datetime();
        $administration_about_to_be_given = new Drug_administration($drug_administration->get_id(), 
                                                 $drug_administration->get_drug(),
                                                 $user,
                                                 $app_now,
                                                 $drug_administration->get_prescription(),
                                                 $memo,
                                                 (int) $quantity
        );

        $errors = $administration_about_to_be_given->validate_administration();

        if ($errors === []) {
            $administration_about_to_be_given->persist();
            $this->redirect("stay", "index", (string) $stay->get_id());    
        }

        (new View("stay"))->show([ "patient" => $patient, 
                                    "stay" => $stay, 
                                    "bed" => $bed,
                                    "room" => $room,
                                    "user" => $employee,
                                    "prescriptions" => $prescriptions,                                "next_drug_administrations" => $next_drug_administrations,
                                    "realized_administrations" => $realized_administrations,
                                    "errors" => $errors]);    }
}
?>