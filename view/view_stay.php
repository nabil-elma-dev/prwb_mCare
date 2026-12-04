<?php
/**
 * @var string $web_root
 * @var Employee $user
 * @var Patient $patient
 * @var Stay $stay
 */
require_once "framework/Configuration.php";
require_once "utils/AppTime.php";
$app_now = AppTime::get_current_datetime();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>mCare</title>
    <base href="<?= $web_root ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"> <!-- implementing icons from bootstrap-->
</head>
<body>
    <div class="container py-4">
        <?php 
            include "card_time.html";
            include "card_employee.html";
        ?>

        <?php if ($patient->has_picture()) : ?>
            <img src = "patients/photo/<?= e((string) $patient->get_id())?>/thumb" 
                alt = "patient's photo" 
                class="img-thumbnail"
                width = <?= Configuration::get("patient_img_width") ?>
                height = <?= Configuration::get("patient_img_height") ?>
            >   

        <?php else: ?>
            <i class = "bi bi-person-square" 
                style = "font-size: 100px"
            ></i>
        <?php endif; ?>
                    
    </div>
</body>

