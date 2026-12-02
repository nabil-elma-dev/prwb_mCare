<?php
declare(strict_types=1);

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/View.php";
require_once "model/Employee.php";
require_once "model/Patient.php";

class ControllerStay extends Controller {
    public function index(): void {
        $this->get_user_id_or_redirect();
    }
    public function realized(): void {}
    public function edit_planned_discharge(): void {}
    public function edit_bed(): void {}
    public function confirm_discharge(): void {}
}
?>