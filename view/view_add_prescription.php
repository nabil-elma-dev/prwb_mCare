<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>mCare</title>
    <base href="<?= $web_root ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/prescription.css">
</head>
<body>
        <div class="container py-4">

             <?php
             include "card_time.html" ;
             include "card_employee.html";
             ?>


            <h1 class="mb-4" > Add prescription</h1>
            <p class="info_patient">

                <?= e($patient->get_last_name())?> <?= e($patient->get_first_name())?>
                - NISS <?= e($patient->get_niss())?>
                - admision <?= e($stay->get_admission_date())?>
                <span  class="badge <?= $status ==="Current" ? "text-bg-success" : "text-bg-info"?>"><?= $status ?></span>
            </p>

            <p class="info_stay">

                Planned dischard : <?= e($stay->get_planned_discharge_date())?>
                App time: <?= e($app_now)?>
            </p>

            <form method="post"
                  class="prescription_form"
                  action="prescription/add/<?= e((string) $stay->get_id())?>">

                <div class="row dates_row">

                    <div class="col-md-6">

                        <label >Start date</label>
                        <input type="date" name ="start_date"
                               class="form-control <?= isset($errors["start_date"]) ? "is-invalid" : "" ?>"
                               value="<?= e($start_date) ?>">

                        <?php foreach ($errors["start_date"] ?? [] as $error) : ?>
                            <div class="invalid-feedback"><?= e($error) ?></div>
                        <?php endforeach; ?>
                    </div>

                    <div class="col-md-6">

                        <label >End date (all lines)</label>
                        <input  type="date" name ="end_date"
                                class="form-control <?= isset($errors["end_date"]) ? "is-invalid" : "" ?>"
                                value="<?= e($end_date) ?>">


                        <?php foreach ($errors["end_date"] ?? [] as $error) : ?>
                            <div  class="invalid-feedback"><?= e($error) ?></div>
                        <?php endforeach; ?>
                        <div >
                            Must be on or before the planned discharge date (<?= e($stay->get_planned_discharge_date()) ?>).
                        </div>

                    </div>
                </div>

                <div class="drugs_list">
                    <p>Drugs (select one or more)</p>
                    <?php foreach ($drugs_all as $drug) : ?>
                        <div class="form-check">
                            <input type="checkbox"
                                   class="form-check-input <?= isset($errors["drugs"]) || isset($errors["drug_". $drug->get_id()]) ? "is-invalid" : "" ?>"
                                   id="<?=$drug->get_id() ?>" name="drugs[]"

                                   value="<?= $drug->get_id() ?>"
                                    <?= in_array($drug->get_id(), $selected_drugs_ids, true) ? "checked" : "" ?>>

                            <label class="form-check-label">
                                <?= e($drug->get_active_ingredient()) ?>
                                (<?= $drug->get_dose_per_administration() ?> / <?= $drug->get_dose_per_day() ?> per day)
                                <span class="badge text-bg-secondary">
                                    <?= $drug->get_times_per_day() ?>x/day</span>
                                <?php if($drug->is_allergenic()) : ?>
                                    <span class="badge text-bg-warning">Allergenic</span>
                                <?php endif; ?>
                            </label>

                        </div>
                    <?php endforeach; ?>

                    <!------ DRug errors----------->
                    <!-- list vide-->
                    <?php foreach ($errors["drugs"] ?? [] as $error) : ?>
                         <div  class="invalid-feedback d-block"> <?= e($error) ?></div>
                    <?php endforeach; ?>

                    <!-- deja precrit ou allegique-->
                    <?php foreach ($drugs_all as $drug) : ?>
                        <?php foreach($errors["drug_". $drug->get_id()] ?? [] as $error) : ?>
                          <div  class="invalid-feedback d-block"> <?= e($error) ?></div>
                        <?php endforeach; ?>
                    <?php endforeach; ?>

                </div>

                <button type="submit" class="btn btn-primary">Create prescription</button>
                <a href="prescription/add/<?= $stay->get_id() ?>" class="btn btn-outline-secondary">Cancel</a>
            </form>


        </div>
</body>
</html>