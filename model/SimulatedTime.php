<?php

declare(strict_types=1);

require_once "framework/Model.php";
require_once "framework/Configuration.php";

class SimulatedTime extends Model {

    public static function get_now(): string {
        $query = self::execute("SELECT `now` FROM simulated_time WHERE id = 1");
        $row = $query->fetch();
        if ($row === false) {
            $now = (string) Configuration::get("app_time_base", "2026-11-15 06:30:00");
        } else {
            $now = (string) $row["now"];
        }
        return $now;
    }

    public static function set_now(string $datetime): void {
        self::execute(
            "UPDATE simulated_time SET `now` = :now WHERE id = 1",
            ["now" => $datetime]
        );
    }
}
