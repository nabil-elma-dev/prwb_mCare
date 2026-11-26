<?php

declare(strict_types=1);

require_once "framework/Model.php";

class Room extends Model {

    public function __construct(
        private ?int $id,
        private int $number,
        private int $service_id
    ) {
    }

    public function get_id(): ?int {
        return $this->id;
    }

    public function get_number(): int {
        return $this->number;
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
        return new Room((int) $row["id"], (int) $row["number"], (int) $row["service_id"]);
    }
}
