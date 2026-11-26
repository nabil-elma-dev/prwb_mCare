<?php

declare(strict_types=1);

require_once "framework/Configuration.php";
require_once "model/SimulatedTime.php";

class AppTime {

    public static function get_base_datetime(): string {
        return (string) Configuration::get("app_time_base", "2026-11-15 06:30:00");
    }

    public static function get_current_datetime(): string {
        return SimulatedTime::get_now();
    }

    public static function add_period(int $amount, string $unit): void {
        if ($amount > 0 && in_array($unit, ["hour", "day", "week"], true)) {
            $dt = new DateTimeImmutable(
                SimulatedTime::get_now(),
                new DateTimeZone("Europe/Brussels")
            );
            $dt = $dt->modify("+{$amount} {$unit}");
            SimulatedTime::set_now($dt->format("Y-m-d H:i:s"));
        }
    }

    public static function reset_to_base(): void {
        SimulatedTime::set_now(self::get_base_datetime());
    }
}
