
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

    <h1 class="mb-4" > Delete prescription #<?= e($prescription->get_id()) ?>?</h1>
        <h4 class="info_patient">

            <?= e($patient->get_last_name())?> <?= e($patient->get_first_name())?>
            - NISS <?= e($patient->get_niss())?>
            - admision <?= e($stay->get_admission_date())?>
            <span  class="badge <?= $status ==="Current" ? "text-bg-success" : "text-bg-info"?>"><?= $status ?></span>
        </h4>

        <div class="delete_box">
            <p>  <strong>Are you sure ?</strong> </p>
            <br>
            <p> Started <?= $prescription->get_start_date() ?></p>
            <ul>
                <?php  foreach ($prescription->get_drug_prescriptions() as $drug): ?>
                    <li>
                        <?= e($drug->get_drug()->get_active_ingredient())?>
                        -->
                        <?= e($drug->get_end_date())?>

                    </li>
                <?php endforeach; ?>

            </ul>
            <p> This will remove the prescription, it's drugs and planned administrations(not yet given). This cannot be undone.</p>
        </div>

        <form method="post"
              action="prescription/confirm_delete/<?= e((string) $prescription->get_id())?>">

            <button type="submit" name="delete" class="btn btn-danger">Yes, Delete prescription</button>
            <a href="stay/index/<?= e((string) $stay->get_id())?>" class="btn btn-secondary">Cancel</a>

        </form>


    </div>
</html>