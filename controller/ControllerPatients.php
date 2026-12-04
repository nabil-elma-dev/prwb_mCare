<?php
declare(strict_types=1);

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/View.php";
require_once "model/Patient.php";

class ControllerPatients extends Controller {

    public function index(): void {
        $this->redirect("main", "index");
    }

    //
    public function photo(): void {
        $this->get_user_id_or_redirect();
        $patient_id = isset($_GET["param1"]) && $_GET["param1"] !== "" ? (int) $_GET["param1"] : 0;
        $patient = Patient::get_by_id($patient_id);
        if ($patient === false || !$patient->has_picture()) {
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