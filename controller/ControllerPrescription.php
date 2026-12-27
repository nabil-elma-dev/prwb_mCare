<?php

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/View.php";
require_once "model/Employee.php";
require_once "model/Stay.php";
require_once "model/Service.php";
require_once "model/Prescription.php";

class ControllerPrescription extends Controller {

public function index(): void {
     $this->redirect("patients", "index");

    }

public function confirm_delete(): void
{
    $user = $this->get_user_id_or_redirect();
    $employe = Employee::get_by_id($user);
    $prescription = Prescription::get_by_id($_GET["param1"] ?? "");

    //verif existance prescittion -> sinon redirect patients

    if($prescription === false){
        Tools::abort("Prescription does not exist", 404);
    }


    $stay = $prescription->get_stay();
    $patient = $stay->get_patient();
    $status = $stay->current_date_in_range() ? "Current" : "upcomming";
    $app_now = AppTime::get_current_datetime();

    //verif droit
    if(  !$employe->is_physician()
        || !$employe->provides_service($stay->get_service()->get_id())
        || $stay->actual_discharge_date_set()){

            $this->redirect("patients", );
        }




    // verif si deja administré -> pas de delete
      if ($prescription->any_drug_already_administered_once()){
          $this->redirect("stay", "index",$stay->get_id());
      }

    //delete si boutton appuyé
    if ( isset($_POST["delete"]) ){
           $prescription->delete();
        $this->redirect("stay", "index", (string) $stay->get_id());
    }

    (new View("delete_prescription")) -> show ([
        "user" => $employe,
        "app_now" =>$app_now,
        "prescription" => $prescription,
        "stay" => $stay,
        "patient" => $patient,
        "bed" => $stay->get_bed(),
        "room" => $stay->get_room(),
        "status" =>$status
    ] );

}

    public function add(): void{
         $user = $this->get_user_id_or_redirect();
         $employe = Employee::get_by_id($user);

        $stay = Stay::get_by_id($_GET["param1"] ?? "");

          if ($stay === false
              || !$employe->is_physician()
              || !$employe->provides_service($stay->get_service()->get_id())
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


          //forumlaire

        $formulaire_submit = isset($_POST["start_date"]);
        $errors = [];
        $drugs_all = Drug::get_all();
        $selected_drugs_ids = [];


        if ($formulaire_submit){
            $start_date = $_POST["start_date"] ?? "";
            $end_date = $_POST["end_date"] ?? "";

            //on recup la tab des drugs input
            $drugs_user_select = $_POST["drugs"] ?? [];

            if (!is_array($drugs_user_select)) {
                $drugs_user_select = [];
            }
            //recup tout les id
            foreach ($drugs_user_select as $raw_id) {
                $id = (int) $raw_id;
                if (!in_array($id, $selected_drugs_ids, true))
                    $selected_drugs_ids[] = $id;
            }
            // recup tout les objets coché
            $selected_drugs = [];
            foreach ($drugs_all as $drug) {
                if(in_array($drug->get_id(), $selected_drugs_ids, true)){
                    $selected_drugs [] = $drug;
                }

            }


            $prescription =new Prescription(null, $stay->get_id(), $employe->get_id(), $start_date);
            $prescription ->set_end_date($end_date);
            $prescription ->set_drugs($selected_drugs);
            $prescription ->set_drug_ids($selected_drugs_ids);
            $errors  = $prescription ->validate();


            //ok ->persist
            if ( empty($errors) && !empty($selected_drugs_ids) ) {
                $prescription ->persist();
                $this->redirect("stay", "index", (string) $stay->get_id());
            }

        }else {
            // submit pas bon ---> on reecrit les valeur  du input
            $today = date("Y-m-d", strtotime($app_now));
            $start_date = max($today, $stay->get_admission_date());
            $end_date = $stay->get_planned_discharge_date() ;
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
             "errors" => $errors,
             "drugs_all" => $drugs_all,
             "selected_drugs_ids" => $selected_drugs_ids,



        ] );
    }

}

?>