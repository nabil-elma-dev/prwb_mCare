<?php

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/View.php";
require_once "model/Employee.php";
require_once "model/Stay.php";

class ControllerPrescription extends Controller {

public function index(): void {
     $this->redirect("patients", "index");

    }

    public function add(): void{
         $user = $this->get_user_id_or_redirect();
         $employe = Employee::get_by_id($user);

         
        $time = AppTime::get_current_datetime();

         if($employe ==null ){
            $this->redirect("patients", "index"); 
         }




         (new View("add_prescription")) -> show ([
            "employe " => $employe, 
            "user" =>$user,
            "app_now" =>$time,

        ] );
    }

}

?>