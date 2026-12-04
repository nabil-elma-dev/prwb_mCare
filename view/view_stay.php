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
</head>
<body>
    <div class="container py-4">
        <?php 
            include "card_time.html";
            include "card_employee.html";
        ?>
        <?= $patient->get_first_name(); ?>
        <br>
        <?= $patient->get_last_name(); ?>
        <br>
        patient's id (<?= $patient->get_id() ?>) should be equal to stay patient's id (<?= $stay->get_patient_id() ?>)
        <br>
        employees.service_id (<?= $user->get_service_id()?>) should be equal to stays.service_id (<?= $stay->get_service_id() ?>)
    </div>
</body>

