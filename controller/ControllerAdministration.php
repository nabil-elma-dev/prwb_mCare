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
        $quantity = filter_var($_POST["quantity"] ?? 0, FILTER_VALIDATE_INT);
        $memo = $_POST["memo"] ?? null;

        /*  
            System error message if quantity is not an int.
            (this case will be handled with javascript in iteration 2)
        */
        if ($quantity === false) {
            Tools::abort("Wrong/missing param or action no permitted");
        }
        

        // redirection towards main if access not granted
        if ($stay === false || $drug_administration === false || !$user->is_nurse() || $_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->redirect("main", "index");    
        }
        
        // retrieving current time
        $app_now = AppTime::get_current_datetime();

        // building drug_administration's object
        /* 
            N.B.:   if user fills quantity field with a string, a system error message is displayed. 
                    Furthermore, if user fills quantity field with a float, it is automatically casted to int
                    these cases will be handled during iteration 2 with javascript 
        */
        $administration_about_to_be_given = new Drug_administration($drug_administration->get_id(), 
                                                 $drug_administration->get_drug(),
                                                 $user,
                                                 $app_now,
                                                 $drug_administration->get_prescription(),
                                                 $memo,
                                                 $quantity
        );

        // scan object
        $errors = $administration_about_to_be_given->validate_administration();

        // persist into PRG if no error has been found
        if ($errors === []) {
            $administration_about_to_be_given->persist(); 
            $this->redirect("stay", "index", (string) $stay->get_id());   
        }

        (new View("stay"))->show([ "patient" => $stay->get_patient(), 
                                    "stay" => $stay, 
                                    "bed" => $stay->get_bed(),
                                    "room" => $stay->get_bed()->get_room(),
                                    "user" => $user,
                                    "prescriptions" => $stay->get_prescriptions(),   
                                    "concerned_drug_administration" => $drug_administration,     
                                    "realized_administrations" => $stay->get_realized_administrations(),
                                    "next_drug_administrations" => $stay->get_next_four_drug_administrations(),
                                    "errors" => $errors]);    }
}
?>