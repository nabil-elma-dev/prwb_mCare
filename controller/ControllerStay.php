<?php
declare(strict_types=1);

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/View.php";
require_once "model/Employee.php";
require_once "model/Patient.php";
require_once "model/Stay.php";
require_once "model/Bed.php";
require_once "model/Room.php";
require_once "model/Prescription.php";

class ControllerStay extends Controller {
    public function index(): void {
        // get employee object 
        $user_in_session_id = $this->get_user_id_or_redirect();
        $employee = Employee::get_by_id($user_in_session_id);
        
        // get stay object
        $stay_id = $_GET["param1"] ?? "";
        $stay = Stay::get_by_id($stay_id);
        
        // Redirect if the stay does not exist or if the employee does not provide the service associated with it        
        if ($stay === false 
            || !$employee->provides_service($stay->get_service_id())) 
        {
            $this->redirect("patient", "index"); // n.b.: my_patient view has not been implemented yet  
        }

        // get patient object
        $patient = Patient::get_by_id($stay->get_patient_id());
        
        // get bed object
        $bed = Bed::get_by_id($stay->get_bed_id());
    
        if ($bed !== false) {
            // get room object
            $room = Room::get_by_id($bed->get_room_id());
        } else {
            $room = false;
        }        
                
        // build view /stay/index
        (new View("stay", "index"))->show([ "patient" => $patient, 
                                    "stay" => $stay, 
                                    "bed" => $bed,
                                    "room" => $room,
                                    "user" => $employee ]);
    }

    public function realized(): void {}
    public function edit_planned_discharge(): void {}
    public function edit_bed(): void {}
    public function confirm_discharge(): void {}
}
?>