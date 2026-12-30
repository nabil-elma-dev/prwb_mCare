<?php
declare(strict_types=1);

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/View.php";
require_once "model/Patient.php";
require_once "model/Employee.php";
require_once "model/Stay.php";
require_once "framework/Tools.php";


class ControllerPatients extends Controller {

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

            $stays = Stay::get_current_and_upcoming($employee->get_service()->get_id(), $today, $until);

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

    public function create(): void{
        $app_now = AppTime::get_current_datetime();
        $user = $this->get_user_id();
        $employe = Employee::get_by_id($user);
        $is_nurse = $employe->is_nurse();


        //Acces -> nurse slmt
        if (!$is_nurse) {
            $this->redirect("patients", "index");
        }

        $formulaire_submit = isset($_POST["create"]);
        $errors = [];


            //recup tout les donnés recu
            $niss = $_POST["niss"] ?? "";
            $last_name = $_POST["last_name"] ?? "";
            $first_name = $_POST["first_name"] ?? "";
            $birth_date = $_POST["birth_date"] ?? "";
            //je veux bool
            $is_allergic = isset($_POST["is_allergic"]);
            $schedule_stay =isset( $_POST["schedule_stay"]);
            //comment stocker l'image en attente?

            if($formulaire_submit){
            //creation obect + persist (eror check)
            $patient = new Patient( null, $niss, $last_name, $first_name, $birth_date, null, $is_allergic );
            $errors = $patient->persist();


            if (empty($errors)){

            $this->redirect("patients", "index");
            }
        }


        (new View("add_patient")) -> show ([
            "user" => $employe,
            "app_now" =>$app_now,
            "errors" => $errors,
            "niss" => $niss,
            "last_name" => $last_name,
            "first_name" => $first_name,
            "birth_date" => $birth_date,
            "is_allergic" => $is_allergic,
            "schedule_stay" => $schedule_stay



        ]);

    }

    public function admit(): void {
        $user_id = $this->get_user_id_or_redirect();
        $employee = Employee::get_by_id($user_id);
        /*
            gameplan:
                - phase 1: send post data to model
                - phase 2a: call persist (with PRG)
                - phase 2b: recall same view by showcasing error messages 
        */
        (new View("schedule_stay"))->show(["user" => $employee]);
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

        if ($patient->has_stay()){
            if (!$employee->has_service()){
                $this->redirect("main", "index");
            }elseif (!$patient->has_stay_in_service($employee->get_service()->get_id())) {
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

        readfile($path_file);
        die();
    }
}

