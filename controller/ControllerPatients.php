<?php
declare(strict_types=1);

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/View.php";
require_once "model/Patient.php";
require_once "model/Employee.php";
require_once "model/Stay.php";


class ControllerPatients extends Controller {

    public function index(): void {
        $this->redirect("main", "index");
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

        if($formulaire_submit){

            //recup tout les donnés recu
            $niss = $_POST["niss"] ?? "";
            $last_name = $_POST["last_name"] ?? "";
            $first_name = $_POST["first_name"] ?? "";
            $birth_date = $_POST["birth_date"] ?? "";
            //je veux bool
            $is_allergic = isset($_POST["is_allergic"]);
            $schedule_stay =isset( $_POST["schedule_stay"]);
            //comment stocker l'image en attente?

            //creation obect + persist (eror check)
            $patient = new Patient( null, $niss, $last_name, $first_name, $birth_date, null, $is_allergic );
            $errors = $patient->persist();

            var_dump($errors);
            if (empty($errors)){
                var_dump("submit Reussit ");
             //   $this->redirect("patients", "index");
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

    public function photo(): void {
        $employee_in_session_id = $this->get_user_id_or_redirect();
        $employee_in_session = Employee::get_by_id($employee_in_session_id);

        $patient_id = isset($_GET["param1"]) && $_GET["param1"] !== "" ? (int) $_GET["param1"] : 0;
        $patient = Patient::get_by_id($patient_id);
        if ($patient === false || !$patient->has_picture()) {
            Tools::abort("Not found", 404);
        }

        // Verifying whether the patient is in a service provided by employee in session
        // made static because this operation does not involve a specific "stay" object
        if (!Stay::patient_and_employee_share_a_service(
                $patient->get_id(), 
                $employee_in_session->get_service()->get_id()
            )
        ) {
            Tools::abort("Not found", 404);
        }

        $main = (string) $patient->get_picture_path();
        $want_thumb = isset($_GET["param2"]) && $_GET["param2"] === "thumb";
        $path = $main;
        if ($want_thumb && str_ends_with($main, ".jpg")) {
            $path = substr($main, 0, -4) . "_thumbnail.jpg";
        }
        if (!is_file($path)) {
            Tools::abort("Not found", 404);
        }
        header("Content-Type: image/jpeg");
        header("Cache-Control: private, max-age=0, must-revalidate");
        header("Content-Length: " . (string) filesize($path));
        readfile($path);
        die();
    }
}
?>