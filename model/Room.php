<?php

declare(strict_types=1);

require_once "framework/Model.php";
require_once "Service.php";

class Room extends Model {

    public function __construct(
        private ?int $id,
        private int $number,
        private Service $service
    ) {
    }

    public function get_id(): ?int {
        return $this->id;
    }

    public function get_number(): int {
        return $this->number;
    }

    public function get_service(): Service {
        return $this->service;
    }

    public static function get_by_id(int $id): Room|false {
        $room = false;
        $stmt = self::execute("SELECT * FROM rooms WHERE id = :id", ["id" => $id]);
        $row = $stmt->fetch();
        if ($row !== false) {
            $room = self::from_row($row);
        }
        return $room;
    }

    private static function from_row(array $row): Room {
        return new Room(
            (int) $row["id"], 
            (int) $row["number"], 
            Service::get_by_id((int) $row["service_id"]));
    }
}
