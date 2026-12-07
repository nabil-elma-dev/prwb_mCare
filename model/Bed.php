<?php

declare(strict_types=1);

require_once "framework/Model.php";
require_once "Room.php";

class Bed extends Model {

    public function __construct(
        private ?int $id,
        private int $position,
        private int $room_id
    ) {
    }

    public function get_id(): ?int {
        return $this->id;
    }

    public function get_position(): int {
        return $this->position;
    }

    public function get_room_id(): int {
        return $this->room_id;
    }

    public function get_room() : Room {
        return Room::get_by_id($this->room_id);
    }

    public static function get_by_id(int $id): Bed|false {
        $bed = false;
        $stmt = self::execute("SELECT * FROM beds WHERE id = :id", ["id" => $id]);
        $row = $stmt->fetch();
        if ($row !== false) {
            $bed = self::from_row($row);
        }
        return $bed;
    }

    private static function from_row(array $row): Bed {
        return new Bed((int) $row["id"], (int) $row["position"], (int) $row["room_id"]);
    }
}
