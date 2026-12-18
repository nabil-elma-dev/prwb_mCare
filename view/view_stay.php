<?php
/**
 * @var string $web_root
 * @var Employee $user
 * @var Patient $patient
 * @var Stay $stay
 * @var Bed $bed
 * @var Room $room
 * @var Drug_administration $concerned_drug_administration
 * @var array $prescriptions
 * @var array $next_drug_administrations
 * @var array $realized_administrations
 * @var array $errors
 */
require_once "framework/Configuration.php";
require_once "utils/AppTime.php";
$app_now = AppTime::get_current_datetime();
$app_now_date = explode(" ",$app_now)[0];
$app_now_hour = explode(" ",$app_now)[1];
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
    <link rel="stylesheet" href="css/stay.css">
</head>

<!--
what's left:
    b) persist if form valid (with PRG), else redirection towards administration/encode with error message 
-->

<body>
    <div class="container py-4">

        <?php 
            include "card_time.html";
            include "card_employee.html";
        ?>

        <!--Section 1 : stay's info--> 
        <section class="stay">

            <div class = "row justify-content-start stay_info">
                <!--First column: image -->
                <div class="col-auto image_column"> 
                    <?php if ($patient->has_picture()) : ?>
                        <img src = "patients/photo/<?= e((string) $patient->get_id())?>" 
                            alt = "patient's photo" 
                            class="img-fluid img-thumbnail"
                            width = <?= Configuration::get("patient_stay_img_width") ?>
                            height = <?= Configuration::get("patient_stay_img_height") ?>
                        >   
                    <?php else: ?>
                        <i  class = "bi bi-person-square patient-icon"></i>
                    <?php endif; ?>  
                </div>

                <!-- Second column : stay details -->           
                <div class="col stay_column">                            
                    <!-- First row : patient's name and badge current/upcoming/discharged/on -->
                    <div class="row 
                        <?php if (!$patient->has_picture()) : ?> 
                            mt-4 
                        <?php endif;?>
                        first_row_patient"
                    > 
                        <span>
                            <h4 class="d-inline"><?= e($patient->get_last_name()) ?></h4>
                            <h4 class="d-inline"><?= e($patient->get_first_name()) ?></h4>
                            <?php if ($stay->it_is_in_the_past()) : ?>
                                <span class="badge rounded-pill text-bg-secondary pt-2"> Discharged on <?= e($stay->get_discharge_date()) ?> </span>
                            <?php elseif ($stay->current_date_in_range()) : ?>
                                <span class="badge rounded-pill bg-success pt-2"> Current </span>
                            <?php elseif ($stay->it_is_tomorrow()) : ?>
                                <span class="badge rounded-pill text-bg-info pt-2"> Upcoming </span>
                            <?php endif; ?>
                        </span>                              
                    </div> 
                        
                    <!-- Second row : niss + (maybe) allergic badge + buttons (if nurse) -->
                    <div class="row row_patient">
                        <span>
                            <span class="niss">
                                NISS <?= e($patient->get_niss()) ?>
                            </span>

                            <?php if ($patient->is_allergic()) : ?>
                                <span class="badge rounded-pill text-bg-warning pt-2"> Allergic </span>
                            <?php endif; ?>
                                
                            <?php if ($user->is_nurse() 
                                && !$stay->actual_discharge_date_set() 
                                && !$stay->it_is_in_the_past()): 
                            ?>
                                <a href="" class="btn btn-sm btn-light nurse_button"> Edit Allergy </a>           
                                <a href="" class="btn btn-sm btn-light nurse_button"> Photo </a>           
                            <?php endif ?>    
                        </span>
                    </div>

                    <!-- Third row : admission and discharge date -->
                    <div class="row row_patient">
                        <span>
                            admission <?= e($stay->get_admission_date()) ?>, planned discharge date <?= e($stay->get_planned_discharge_date()) ?>.
                        </span>
                    </div>

                    <!-- Fourth row : room + bed + buttons according to employee.role  -->
                    <div class="row row_patient">
                        <span>
                            <?php if ($bed !== null && $room !== false) : ?>
                                <span> bed: room <?= e($room->get_number()) ?> / position <?= e($bed->get_position()) ?> </span>                       
                            <?php else : ?> 
                                <span> bed: unassigned </span>                     
                            <?php endif ?>
                                
                            <?php if (!$stay->actual_discharge_date_set() && !$stay->it_is_in_the_past()) : ?>
                                <?php if ($user->is_nurse()): ?>
                                    <a href="" class="btn btn-sm btn-light nurse_button"> Change bed </a>           
                                    <a href="" class="btn btn-sm btn-light nurse_button"> Confirm discharge </a> 
                                <?php elseif ($user->is_physician()) : ?>
                                    <a href="" class="btn btn-sm btn-light nurse_button"> Confirm discharge </a>       
                                <?php endif ?>
                            <?php endif ?>
                        </span>                   
                    </div>
                </div>
            </div>
        </section>


        <!-- Section 2 : prescription(s) info -->        
        <section class="prescription">
            <div class="d-flex mt-3">
                <h5>Active prescriptions</h5> 
                <?php if ($user->is_physician() && !$stay->it_is_in_the_past()): ?>
                    <a href="" class="btn btn-sm btn-primary mx-3 mb-3">Add prescription</a>
                <?php endif; ?>
                <?php if ($stay->exist_prescriptions()) : ?>   
            </div>
            
            <table class="table table-striped align-top">
                    
                <!--prescription's head-->
                <thead>
                    <tr>
                        <th class="fw-bold"> ID </th>
                        <th class="fw-bold"> Start </th>
                        <th class="fw-bold"> Physician </th>
                        <th class="fw-bold"> Drugs </th>
                    </tr>           
                </thead>

                <!-- prescription's data -->
                <tbody>
                    <?php foreach ($prescriptions as $prescription) : ?>
                    <tr>
                            <td> <?= e($prescription->get_id()) ?> </td>
                            <td> <?= e($prescription->get_start_date()) ?> </td>
                            <td>
                                <?php $physician = $prescription->get_physician(); ?>
                                <?= e($physician->get_id()) ?>
                                <?= e($physician->get_first_name()) ?>
                                <?= e($physician->get_last_name()) ?>
                            </td>

                            <td>
                                <?php $drug_prescriptions = $prescription->get_drug_prescriptions(); ?>
                                <ul class="ps-3 mb-0">
                                    <?php foreach ($drug_prescriptions as $drug_prescription) :?>
                                        <?php $drug = $drug_prescription->get_drug(); ?>
                                        <li>                                            
                                            <?= e($drug->get_active_ingredient()) ?>
                                            <?= e($drug->get_dose_per_administration()) ?>
                                            <i class="bi bi-dash-lg"></i>
                                            <?= e($drug->get_times_per_day()) ?>x/day
                                            <i class="bi bi-arrow-right-short"></i>
                                            <?= e($drug_prescription->get_end_date()) ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                                    <?php if ($prescription->any_drug_already_administered_once()) : ?>
                                        <p class="text-muted mb-0">    
                                            <small>
                                                Already administered — cannot delete.
                                            </small>
                                        </p>
                                    <?php endif; ?>
                            </td> 
                                <?php if ($user->is_physician() && !$prescription->any_drug_already_administered_once()) : ?>
                                    <td>
                                        <a href="" class="btn btn-sm btn-outline-danger mt-2">
                                            Delete
                                        </a>
                                    </td>
                                <?php endif; ?>                   
                            </tr>
                        <?php endforeach; ?>    
                    </tbody>                
                </table>

            <?php else : ?>
                <p> No active prescriptions at this App Time. </p>
            <?php endif; ?> 
        
        </section>           

        <!-- Section 3 : next drug prescriptions -->        
        <section class="drug_administration">
           
            <h5 class="mt-3"> Next administrations </h5> 
            
            <?php if ($stay->exist_prescriptions()) : ?> 
                <table class="table table-sm">

                    <!--administration's head-->
                    <thead>
                        <tr>
                            <th class="fw-bold"> When </th>
                            <th class="fw-bold"> Drug </th>
                            <th class="fw-bold"> Prescribe Dose </th>
                            <?php if ($user->is_nurse()): ?>
                                <th class="fw-bold"> Encode </th>
                            <?php endif; ?>
                        </tr>           
                    </thead> 

                    <!-- administration's data -->
                    <?php foreach ($next_drug_administrations as $drug_administration):  ?>
                        <?php 
                            $name_class;
                            if ($drug_administration->in_late_grace_hours()) {
                                $name_class = "table-warning";
                            } elseif ($drug_administration->beyond_late_grace_hours()) {
                                $name_class = "table-danger";
                            } else {
                                $name_class = "to_take_later";
                            }
                        ?>
                        <tr class="<?= $name_class ?>" >
                            <td> 
                                <?= e($drug_administration->get_administered_at()) ?> 
                                <?php if ($drug_administration->in_late_grace_hours()): ?>
                                    <span class="badge text-bg-warning"> due </span>
                                <?php elseif ($drug_administration->beyond_late_grace_hours()) : ?>
                                    <span class="badge text-bg-danger"> late </span>
                                <?php endif; ?>
                            </td>
                            <td> <?= e($drug_administration->get_drug()->get_active_ingredient())?> </td>
                            <td> <?= e($drug_administration->get_drug()->get_dose_per_administration()) ?> </td>

                            <!-- form for nurse -->
                            <?php if ($user->is_nurse() && !$drug_administration->administration_for_later()): ?>
                                <td> 
                                    <form action="administration/encode/<?= e($stay->get_id()); ?>/<?= e($drug_administration->get_id()) ?>" method="post">
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th> <label for="qty" class="fw-bold"> Qty </label> </th>
                                                    <th> <label for="memo" class="fw-bold d-block"> Memo </label> </th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr>
                                                    <td> <input type="text" name="quantity" size=<?= Configuration::get("qty_administered_txtfield_size") ?>> </td>
                                                    <td> <input type="text" name="memo" placeholder="required if qty < dose"> </td>
                                                    <td> <input type="submit" value="Save" class="btn btn-sm btn-primary"> </td>
                                                </tr>
                                                <tr>
                                                    <?php if (isset($errors) && $errors !== []) : ?>
                                                        <p class="text-muted mb-0 bg-red"> 
                                                            <?php if ($drug_administration->get_id() === $concerned_drug_administration->get_id()) : ?>
                                                            <ul>
                                                                <?php foreach ($errors as $error): ?>
                                                                    <li>
                                                                        <small>
                                                                            <?= $error ?>
                                                                        </small>
                                                                    </li>
                                                                <?php endforeach; ?>
                                                            </ul>   
                                                            <?php endif; ?>
                                                        </p>
                                                    <?php endif; ?>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </form> 
                                </td>
                            <?php elseif ($user->is_nurse()): ?>
                                <td>Later</td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </table>
            
            <?php else : ?>
                <p> No upcoming administration. </p>
            <?php endif; ?>

        </section>

        <!-- Section 4: realized administrations --> 
        <section class="administered">

            <h5 class="mt-3">Realized administrations</h5> 
            
            <?php if (count($realized_administrations) > 0) : ?>
            
                <small>showing the 5 most recent out of <?= count($realized_administrations) ?> </small>
                
                <table class="table table-striped align-top">
                    <!-- realization's header -->
                    <thead>
                        <tr>
                            <th class="fw-bold"> When </th>
                            <th class="fw-bold"> Drug </th>
                            <th class="fw-bold"> Qty </th>
                            <th class="fw-bold"> By </th>
                            <th class="fw-bold"> Memo </th>
                        </tr> 
                    </thead>
                    
                    <!-- realization's data -->
                    <tbody>
                            <?php for ($i = 0; $i < Configuration::get("realized_preview_limit"); ++$i) : ?>
                            <tr>
                                <td> <?= $i < count($realized_administrations) ? e($realized_administrations[$i]->get_administered_at()) : "" ?> </td>
                                <td> <?= $i < count($realized_administrations) ? e($realized_administrations[$i]->get_drug()->get_active_ingredient()) : "" ?> </td>
                                <td> <?= $i < count($realized_administrations) ? e($realized_administrations[$i]->get_quantity()) : "" ?> </td>
                                <td> 
                                    <?= $i < count($realized_administrations) ? e($realized_administrations[$i]->get_employee()->get_id()) : "" ?> 
                                    <?= $i < count($realized_administrations) ? e($realized_administrations[$i]->get_employee()->get_first_name()) : "" ?> 
                                    <?= $i < count($realized_administrations) ? e($realized_administrations[$i]->get_employee()->get_last_name()) : "" ?>
                                </td>
                                <td> <?= $i < count($realized_administrations) ? e($realized_administrations[$i]->get_memo()) : "" ?> </td>
                            </tr>
                            <?php endfor; ?>
                    </tbody>
                </table>

                <?php if (count($realized_administrations) > Configuration::get("realized_preview_limit")) : ?>
                    <a href="" class="btn btn-sm btn-outline-secondary"> Show all </a>  
                <?php endif ?>     
            
            <?php else : ?>
                <p> None yet. </p>
            <?php endif ?>
        </section>
    </div>    
</body>
</html>