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

         
        $time = AppTime::get_current_datetime();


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




         (new View("add_prescription")) -> show ([
            "user" => $employe, 
            "app_now" =>$time,
             "stay" => $stay,
             "patient" => $patient,
             "status" => $status,
             "bed" => $stay->get_bed(),
             "room" => $stay->get_room()



        ] );
    }

}

?>