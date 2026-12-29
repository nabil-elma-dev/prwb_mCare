<?php
declare(strict_types=1);

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/View.php";
require_once "model/Employee.php";
require_once "model/Stay.php";
require_once "model/Drug_administration.php";

class ControllerStay extends Controller {
    public function index(): void {
        // get employee object 
        $user_in_session_id = $this->get_user_id_or_redirect();
        $employee = Employee::get_by_id($user_in_session_id);
        // get stay object
        $stay_id = $_GET["param1"] ?? "";
        $stay = Stay::get_by_id($stay_id);

        $service = $stay !== false ? $stay->get_service() : false; // mandatory check, otherwise member method on boolean would trigger an error
        
        $this->employee_provides_service_for_existing_stay_or_redirect($stay, $employee, $service);

        // updating bed_id at null if hospitalization ended yesterday
        if ($stay->get_bed() !== null && $stay->it_is_in_the_past()) {
            $stay->vacate_bed_after_discharge();
            $this->redirect("stay", "index", $stay_id);
        }

        // get patient object
        $patient = $stay->get_patient();
        
        // get bed object
        $bed = $stay->get_bed();
    
        // get room object
        $room = $stay->get_room();
        
        // get array of prescriptions        
        $prescriptions = $stay->get_prescriptions();
    
        // get next 4 drug administrations
        $next_drug_administrations = $stay->get_next_four_drug_administrations();

        // get realized administrations
        $realized_administrations = $stay->get_realized_administrations();

        // build view
        (new View("stay"))->show([ "patient" => $patient, 
                                    "stay" => $stay, 
                                    "bed" => $bed,
                                    "room" => $room,
                                    "user" => $employee,
                                    "prescriptions" => $prescriptions,
                                    "next_drug_administrations" => $next_drug_administrations,
                                    "realized_administrations" => $realized_administrations]);
    }
    

    public function realized(): void {
        // get employee object 
        $user_in_session_id = $this->get_user_id_or_redirect();
        $employee = Employee::get_by_id($user_in_session_id);
        
        // get stay object
        $stay_id = $_GET["param1"] ?? "";
        $stay = Stay::get_by_id($stay_id);

        $service = $stay !== false ? $stay->get_service() : false; // mandatory check, otherwise member method on boolean would trigger an error

        $this->employee_provides_service_for_existing_stay_or_redirect($stay, $employee, $service);        

        // get patient object
        $patient = $stay->get_patient();

        // get realized administrations
        $realized_administrations = $stay->get_realized_administrations();

        (new View("show_realized"))->show([ "user" => $employee, 
                                            "patient" => $patient,
                                            "stay" => $stay,
                                            "room" => $stay->get_room(),
                                            "bed" => $stay->get_bed(), // bed and room data sent for employee html card
                                            "realized_administrations" => $realized_administrations]);

    }

    public function edit_planned_discharge(): void {}
    public function edit_bed(): void {}
    public function confirm_discharge(): void {}

    private function employee_provides_service_for_existing_stay_or_redirect(   Stay | bool $stay, 
                                                                                Employee | bool $employee, 
                                                                                Service | bool $service
                                                                            ) : void 
    {
        // Redirect if the stay does not exist or if the employee does not provide the service associated with it        
        if ($stay === false 
            || !$employee->provides_service($service->get_id())) 
        {
            $this->redirect("patients", "index"); // n.b.: my_patient view has not been implemented yet  
        }      
    }
}
?>