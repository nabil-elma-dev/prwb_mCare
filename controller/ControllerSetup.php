<?php

declare(strict_types=1);

require_once "framework/Controller.php";
require_once "framework/Configuration.php";
require_once "framework/Tools.php";
require_once "framework/View.php";

class ControllerSetup extends Controller {

    public function index(): void {
        $this->install();
    }

    public function install(): void {
        $_SESSION = [];
        session_destroy();

        try {
            $dbtype = Configuration::get("dbtype");
            $dbhost = Configuration::get("dbhost");
            $dbname = Configuration::get("dbname");
            $dbuser = Configuration::get("dbuser");
            $dbpassword = Configuration::get("dbpassword");

            $pdo = new PDO(
                "{$dbtype}:host={$dbhost};charset=utf8mb4",
                $dbuser,
                $dbpassword,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );

            $schema = file_get_contents("database/{$dbname}.sql");
            if ($schema === false) {
                throw new Exception("Schema file database/{$dbname}.sql is missing.");
            }
            $pdo->exec($schema);

            $seed_path = "database/{$dbname}_seed.sql";
            $seed_status = "missing";
            if (file_exists($seed_path)) {
                $seed = file_get_contents($seed_path);
                if ($seed === false) {
                    throw new Exception("Could not read {$seed_path}.");
                }
                if (trim($seed) !== "") {
                    $pdo->exec($seed);
                    $seed_status = "imported";
                } else {
                    $seed_status = "empty";
                }
            }

            $app_time_base = (string) Configuration::get("app_time_base", "2026-11-15 06:30:00");
            $pdo->exec("USE `{$dbname}`");
            $stmt = $pdo->prepare("UPDATE simulated_time SET `now` = :now WHERE id = 1");
            $stmt->execute(["now" => $app_time_base]);

            $photos_ok = true;
            $photos_error = null;
            try {
                $this->sync_seed_images("patients");
                $this->sync_seed_images("employees");
            } catch (Exception $img_exc) {
                $photos_ok = false;
                $photos_error = $img_exc->getMessage();
            }

            (new View("setup"))->show([
                "seed_status" => $seed_status,
                "seed_path" => $seed_path,
                "app_time_base" => $app_time_base,
                "photos_ok" => $photos_ok,
                "photos_error" => $photos_error,
            ]);
        } catch (Exception $exc) {
            throw new Exception("Database access error: " . $exc->getMessage());
        }
    }

    private function sync_seed_images(string $kind): void {
        if ($kind !== "patients" && $kind !== "employees") {
            throw new Exception("Unknown seed image kind.");
        }
        $dest_root = "uploads/{$kind}";
        $src_root = "database/seed_images/{$kind}";

        if (!is_dir("uploads") && !@mkdir("uploads", 0775, true) && !is_dir("uploads")) {
            throw new Exception("Could not create uploads/ (permissions).");
        }
        if (!is_file("uploads/.htaccess")) {
            @file_put_contents("uploads/.htaccess", "Deny from all\n");
        }
        if (is_dir($dest_root)) {
            $this->delete_tree($dest_root);
        }
        if (!is_dir($src_root)) {
            if (!@mkdir($dest_root, 0775, true) && !is_dir($dest_root)) {
                throw new Exception("Could not create {$dest_root} (permissions).");
            }
        } else {
            $this->copy_tree($src_root, $dest_root);
        }
    }

    private function delete_tree(string $dir): void {
        $items = is_dir($dir) ? scandir($dir) : false;
        if ($items !== false) {
            foreach ($items as $item) {
                if ($item !== "." && $item !== "..") {
                    $path = $dir . "/" . $item;
                    if (is_dir($path)) {
                        $this->delete_tree($path);
                    } else {
                        @unlink($path);
                    }
                }
            }
            @rmdir($dir);
        }
    }

    private function copy_tree(string $src, string $dest): void {
        if (!is_dir($dest) && !@mkdir($dest, 0775, true) && !is_dir($dest)) {
            throw new Exception("Could not create {$dest} (check write permissions for the web server user).");
        }
        $items = scandir($src);
        if ($items !== false) {
            foreach ($items as $item) {
                if ($item !== "." && $item !== "..") {
                    $from = $src . "/" . $item;
                    $to = $dest . "/" . $item;
                    if (is_dir($from)) {
                        $this->copy_tree($from, $to);
                    } else {
                        if (!copy($from, $to)) {
                            throw new Exception("Could not copy {$from} → {$to}.");
                        }
                    }
                }
            }
        }
    }
}
