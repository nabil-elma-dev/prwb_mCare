<?php
/**
 * @var string $web_root
 * @var Employee $user
 * @var Patient $patient
 * @var Stay $stay
 * @var Bed $bed
 * @var Room $room
 * @var array $prescriptions
 * @var array $next_drug_administrations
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
                            <?php if ($stay->actual_discharge_date_set() || $stay->it_is_in_the_past()) : ?>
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
                            admission <?= $stay->get_admission_date() ?>, planned discharge date <?= $stay->get_planned_discharge_date() ?>.
                        </span>
                    </div>

                    <!-- Fourth row : room + bed + buttons according to employee.role  -->
                    <div class="row row_patient">
                        <span>
                            <?php if ($bed !== false && $room !== false) : ?>
                                <span> bed: room <?= $room->get_number() ?> / position <?= $bed->get_position() ?> </span>                       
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
            <h5 class="mt-3">Active prescriptions</h5> 
            <?php if ($stay->exist_prescriptions()) : ?>   
                
                <!-- Row 1 - titles -->
                <div class="row mt-1 prescription_head">
                    <!-- Column 1: ID -->
                    <div class="col-1">
                        <div class="row prescription_title">
                            <span class="fw-bold">ID</span>
                        </div>
                    </div>
            
                    <!-- Column 2:  start -->
                    <div class="col-2">
                        <div class="row prescription_title">
                            <span class="fw-bold">Start</span>
                        </div>
                    </div>
            
                    <!-- Column 3 : Physician -->    
                    <div class="col-3">
                        <div class="row prescription_title">
                            <span class="fw-bold">Physician</span>
                        </div>
                    </div>

                    <!-- Column 4 : Drugs -->    
                    <div class="col-auto">
                        <div class="row prescription_title">
                            <span class="fw-bold drugs_column">Drugs</span>
                        </div>
                    </div>
                </div>

                <!-- Row 2 - data -->    
                <div class="row mt-1 prescription_info">            
                    <!-- Column 1 : prescription_id -->    
                    <div class="col-1">
                        <?php foreach ($prescriptions as $prescription) : ?>
                            <div class="row prescription_data">
                                <span> <?= $prescription->get_id() ?> </span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Column 2 : start_date -->    
                    <div class="col-2">
                        <?php foreach ($prescriptions as $prescription) : ?>
                            <div class="row prescription_data">
                                <span> <?= $prescription->get_start_date() ?> </span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Column 3 : Physician informations -->    
                    <div class="col-3">
                        <div class="row prescription_data">
                            <span> <?= $user->get_id() ?> 
                                <?= $user->get_first_name() ?> 
                                <?= $user->get_last_name() ?> 
                            </span>
                        </div>
                    </div>

                    <!-- Column 4 : Drug specs -->    
                    <div class="col-auto">
                        <div class="row prescription_data">
                            <?php 
                                $drug_prescriptions = $prescription->get_drug_prescriptions();
                                foreach ($prescriptions as $prescription) : 
                            ?>
                                <ul class="col-auto d-inline">
                                    <?php foreach ($drug_prescriptions as $drug_prescription) :?>
                                        <?php $drug = $drug_prescription->get_drug(); ?>
                                        <li class> 
                                            <?= $drug->get_active_ingredient() ?> 
                                            <?= $drug->get_dose_per_administration() ?>
                                            <i class="bi bi-dash-lg"></i>  
                                            <?= $drug->get_times_per_day() ?>x/day <i class="bi bi-arrow-right-short"></i> 
                                            <?= $drug_prescription->get_end_date(); ?> 
                                            <?php if ($prescription->any_drug_already_administered_once()) : ?>
                                                <p>
                                                    <small>
                                                        Already administered <i class="bi bi-dash-lg"></i> cannot delete
                                                    </small>
                                                </p>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul> 
                                <?php if (!$prescription->any_drug_already_administered_once() 
                                    && $user->is_physician()) 
                                : ?>
                                    <div class="col-2">
                                        <a href="" class="btn btn-sm btn-outline-danger ms-3 mt-2"> Delete </a>                
                                    </div>
                                <?php endif ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                </div>

            <?php else : ?>
                <p> No active prescriptions at this App Time. </p>
            <?php endif; ?>        
        </section>           

        <section class="drug_administration">
            <h5 class="mt-3"> Next administrations </h5> 
            <?php if ($stay->exist_prescriptions()) : ?>   
                
                <!-- Row 1 - titles -->
                <div class="row mt-1 administrations_due_head">
                    <!-- Column 1: When -->
                    <div class="col-3">
                        <span class="fw-bold">When</span>
                    </div>
            
                    <!-- Column 2:  Drug -->
                    <div class="col-2">
                        <span class="fw-bold">Drug</span>
                    </div>
            
                    <!-- Column 3 : Prescribed dose -->    
                    <div class="col-3">
                        <span class="fw-bold">Prescribe Dose</span>
                    </div>

                    <?php if ($user->is_nurse()): ?>
                        <!-- Column 4 : Encode -->    
                        <div class="col-auto">
                            <div class="row prescription_title">
                                <span class="fw-bold drugs_column">Encode</span>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            
                <!-- Row 2 - data -->
                <div class="row mt-1 administrations_due_info">

                    <!-- Column 1: Administered at -->
                    <div class="col-3">
                        <?php foreach ($next_drug_administrations as $drug_administration):  ?>
                            <div class="row administration_due_data">
                                <span> <?= $drug_administration->get_administered_at()?> </span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Column 2: Drug -->
                    <div class="col-2">
                        <?php foreach ($next_drug_administrations as $drug_administration):  ?>
                            <div class="row administration_due_data">
                                <span> <?= $drug_administration->get_drug()->get_active_ingredient()?> </span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Column 3: Dose --> 
                    <div class="col-auto">
                        <?php foreach ($next_drug_administrations as $drug_administration):  ?>
                            <div class="row administration_due_data">
                                <span> <?= $drug_administration->get_drug()->get_dose_per_administration()?> </span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Column 4: if nurse, encode --> 
                    <?php if ($user->is_nurse()): ?>
                        <div class="col-auto">
                            <?php foreach ($next_drug_administrations as $drug_administration):  ?>
                                <!--TODO: encode column-->
                                <!-- TODO: refactoring by converting "active prescription" and "next administrations" into tables"
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            <?php else : ?>
                <p> No upcoming administration. </p>
            <?php endif; ?>
                
        </section>
    </div>    
</body>
</html>