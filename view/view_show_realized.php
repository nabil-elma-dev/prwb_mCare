<?php 
/*
 * @var string $web_root
 * @var Employee $user
 * @var Patient $patient
 * @var Stay $stay
*/
    require_once "framework/Configuration.php";
    require_once "utils/AppTime.php";
    $app_now = AppTime::get_current_datetime();
    $app_now_date = explode(" ",$app_now)[0];
    $app_now_hour = explode(" ",$app_now)[1];
?>

<DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>mCare</title>
    <base href="<?= $web_root ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"> <!-- implementing icons from bootstrap-->
    <link rel="stylesheet" href="css/stay.css">
</head>

<body>
    <div class="container py-4">

        <?php 
            include "card_time.html";
            include "card_employee.html";
        ?>

        <section class = "patient_data">
            <h4>Realized administrations</h4>
            <div>
                <?= e($patient->get_last_name()) ?>
                <?= e($patient->get_first_name()) ?>
                <i class="bi bi-dash-lg"></i>
                NISS <?= e($patient->get_niss()) ?>
                <i class="bi bi-dash-lg"></i>
                admission <?= e($stay->get_admission_date()) ?>

                <?php if ($stay->it_is_in_the_past()) : ?>
                    <span class="badge rounded-pill text-bg-secondary pt-2"> Discharged on <?= e($stay->get_discharge_date()) ?> </span>
                <?php elseif ($stay->current_date_in_range()) : ?>
                    <span class="badge rounded-pill bg-success pt-2"> Current </span>
                <?php elseif ($stay->it_is_tomorrow()) : ?>
                    <span class="badge rounded-pill text-bg-info pt-2"> Upcoming </span>
                <?php endif; ?>
            </div>
        </section>

        <section class = "administered_drugs">

        </section>
    </div>    
</body>
</html>