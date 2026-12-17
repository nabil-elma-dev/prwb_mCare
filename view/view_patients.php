<?php

/**
 * @var string $web_root
 * @var Employee $user
 * @var Stay $stay
 * @var Stay[] $stays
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
    <base href="<?= $web_root ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container py-4">

        <?php include "card_time.html" ?>
        <?php include "card_main.html" ?>
        <?php if (!$user->has_service()): ?>
            <div class="alert alert-warning mb-0">
                    You are not assigned to a service yet.
            </div>
        <?php else: ?>

        <div class="d-flex align-items-center mb-4 gap-2">

            <h1 class="fs-2">My patients</h1>

            <?php if ($user->is_nurse()): ?>
                <a href="patients/create" class="btn btn-primary">New patient</a>
                <a href="patients/admit" class="btn btn-light border-primary">Schedule stay</a>
            <?php endif; ?>
        </div>

        <div>
            <span>Current stays and admissions within the next <?= Configuration::get("my_patients_upcoming_hours") ?> hours.</span>
        </div>

        <table class="table align-middle">
            <thead>
                <tr>
                    <th class="w-25">Patient</th>
                    <th>NISS</th>
                    <th>Admission</th>
                    <th>Planned discharge</th>
                    <th>Room / bed</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stays as $stay): ?>
                <?php
                     if ($stay->has_late_medication()){
                        $td_color = "table-danger";
                        $btn_color = "btn btn-danger";
                     }elseif($stay->has_due_medication()){
                        $td_color = "table-warning";
                        $btn_color = "btn btn-warning";
                     }else{
                        $td_color = "";
                        $btn_color = "btn btn-primary";
                     }
                ?>
                    <tr class="<?= $td_color ?>" >
                        <td>
                            <?php $patient = $stay->get_patient(); ?>
                            <?php if ($patient->has_picture()): ?>
                                <img src="patients/photo/<?= e((string) $stay->get_patient_id()) ?>"
                                    alt="photo"
                                    class="img-fluid img-thumbnail"
                                    width = <?=  Configuration::get("picture_width") ?>
                                    height = <?=  Configuration::get("picture_height") ?>
                                >
                            <?php endif; ?>
                                
                            <?= e($patient->get_last_name()) ?>
                            <?= e($patient->get_first_name()) ?>
                            <?php if ($patient->is_allergic()): ?>
                                <span class="badge rounded-pill text-bg-warning">Allergic</span>
                            <?php endif; ?>
                            <?php if ($stay->has_late_medication()): ?>
                                <span class="badge rounded-pill text-bg-danger">Medication late</span>
                            <?php elseif ($stay->has_due_medication()): ?>
                                <span class="badge rounded-pill text-bg-warning">Medication due</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= e($patient->get_national_registry_number()) ?>
                        </td>
                        <td>
                            <?= e($stay->get_admission_date()) ?>
                        </td>
                        <td>
                            <?= e($stay->get_discharge_date()) ?>
                        </td>
                        <td>
                            <?php $bed = $stay->get_bed();
                                if($bed !== false){
                                    echo e((string) $bed->get_room()->get_number()) ;
                                    echo ' / '; 
                                    echo e((string) $bed->get_position());
                                }else{
                                    echo '-';
                                }
                            ?>
                        </td>
                        <td>
                            <?php $status = e((string)$stay->get_status()); ?>
                            <?php if ($status === "Upcoming"): ?>
                                <span class="badge rounded-pill text-bg-info"> <?= $status ?> </span>
                            <?php elseif($status === "Current"): ?>
                                <span class="badge rounded-pill text-bg-success"> <?= $status ?> </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href = "stay/index/ <?= e((string) $stay->get_id()) ?>" class="<?= $btn_color ?>">Open</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</body>

</html>