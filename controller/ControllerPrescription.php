<?php

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/View.php";
require_once "model/Employee.php";
require_once "model/Stay.php";
require_once "model/Service.php";

class ControllerPrescription extends Controller {

public function index(): void {
     $this->redirect("patients", "index");

    }

    public function add(): void{
         $user = $this->get_user_id_or_redirect();
         $employe = Employee::get_by_id($user);

        $stay = Stay::get_by_id($_GET["param1"] ?? "");

          if ($stay === false
              || !$employe->is_physician()
              || !$employe->provides_service($stay->get_service_id())
            || $stay->actual_discharge_date_set()
          || $stay->it_is_in_the_past())
        {
            $this->redirect("patients", "index"); 
         }

          //info patient pou entete
          $patient = $stay->get_patient();
          $status = $stay->current_date_in_range() ? "Current" : "upcomming";

          //time
        $app_now = AppTime::get_current_datetime();
          $today = date("Y-m-d"). strtotime($app_now);
          $start_date = max($today, $stay->get_admission_date());
          $end_date = $stay->get_planned_discharge_date();


          //forumlaire

        $formulaire_submit = isset($_POST["star_sate"]);
        $errors = [];

        if ($formulaire_submit){
            $start_date = $_POST["start_date"];
            $end_date = $_POST["end_date"];

            $prescription =new Prescription(null, $stay->get_id(), $employe->get_id(), $end_date);
            $errors  = $prescription ->validate($stay, $end_date);
        }else {
            // submit pas bon ---> on reecrit les valeur par defaut du input
            $today = date("Y-m-d", strtotime($app_now));
            $start_date = max($today, $stay->get_admission_date());
            $end_date = $stay->get_planned_discharge_date();
        }

         (new View("add_prescription")) -> show ([
            "user" => $employe, 
            "app_now" =>$app_now,
             "stay" => $stay,
             "patient" => $patient,
             "status" => $status,
             "bed" => $stay->get_bed(),
             "room" => $stay->get_room(),
             "start_date" => $start_date,
             "end_date" => $end_date,
             "errors" => $errors



        ] );
    }

}

?>