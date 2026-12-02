<?php
declare(strict_types=1);

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/View.php";
require_once "model/Employee.php";
require_once "model/Patient.php";

class ControllerAdministration extends Controller {
    public function encode() : void {
        $this->get_user_id_or_redirect();
    }
}
?>