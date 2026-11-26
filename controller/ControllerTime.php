<?php

declare(strict_types=1);

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "utils/AppTime.php";

class ControllerTime extends Controller {

    public function index(): void {
        $this->redirect();
    }

    public function add(): void {
        $amount = $_POST["amount"] ?? null;
        $unit = $_POST["unit"] ?? null;
        if ($amount !== null && $unit !== null) {
            AppTime::add_period((int) $amount, $unit);
            $this->redirect_back();
        }
        $this->redirect();
    }

    public function reset(): void {
        if (isset($_POST["reset"])) {
            AppTime::reset_to_base();
            $this->redirect_back();
        }
        $this->redirect();
    }

    private function redirect_back(): void {
        $web_root = Configuration::get("web_root");
        $referer = $_SERVER["HTTP_REFERER"] ?? "";
        if ($referer !== "") {
            $path = parse_url($referer, PHP_URL_PATH) ?? "";
            if (is_string($path) && str_starts_with($path, $web_root)) {
                header("Location: $referer", true, 303);
                die();
            }
        }
        $this->redirect();
    }
}
