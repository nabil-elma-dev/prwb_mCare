
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>mCare</title>
    <base href="<?= $web_root ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">

 <link rel="stylesheet" href="css/patients.css">
</head>
<body>
<div class="container py-4">
    <?php
    include "card_time.html" ;
    include "card_employee.html";
    ?>

    <h1 class="mb-4" >New Patient </h1>
    <p class="info_patient">
        Encode identity (NISS must match birth date). Photo is optionnal.
    </p>

    <form method="Post"
          class="patient_creat_form"
          action="patients/create">
        <div>
                <label> NISS </label>
                <input type="text" name="niss" id="niss"
                        class="form-control <?=isset($errors["niss"]) ? "is-invalid": "" ?>"
                        value="<?= e($niss) ?>">

                <?php foreach($errors["niss"] ?? [] as $error) : ?>
                <div class="invalid-feedback"><?=e($error)?></div>
                <?php endforeach ?>
        </div>
        <div>
                <label>Last name </label>
                <input type="text" name="last_name" id="last_name"
                       class="form-control <?=isset($errors["last_name"]) ? "is-invalid": "" ?>"
                       value="<?= e($last_name) ?>">
            <?php foreach($errors["last_name"] ?? [] as $error) : ?>
                <div class="invalid-feedback"><?=e($error)?></div>
            <?php endforeach ?>

        </div>
        <div>
            <label>First name </label>
            <input type= "text" name="first_name" id="first_name"
                   class="form-control <?=isset($errors["first_name"]) ? "is-invalid": "" ?>"
                   value="<?= e($first_name) ?>">

            <?php foreach($errors["first_name"] ?? [] as $error) : ?>
                <div class="invalid-feedback"><?=e($error)?></div>
            <?php endforeach ?>
        </div>
        <div>
            <label>Bith date</label>
            <input type="date" name="birth_date" id="birth_date"
                   class="form-control <?=isset($errors["birth_date"]) ? "is-invalid": "" ?>"
                   value="<?= e($birth_date) ?>">

            <?php foreach($errors["birth_date"] ?? [] as $error) : ?>
                <div class="invalid-feedback"><?=e($error)?></div>
            <?php endforeach ?>
        </div>

        <div>
            <label> Patient is allergic</label>
            <input type= "checkbox" name="is_allergic" id="is_allergic"
            <?= $is_allergic ? "checked" : "" ?>>
        </div>
        <div>
            <label>Head photo (optionnal) </label>
            <input type="file" name="head_photo" id="head_photo">
        </div>

        <div>
            <label>Schedule hospitalization next</label>
            <input type="checkbox" name="schedule_stay" id="schedule_stay"
            <?= $schedule_stay ? "checked" : "" ?>>
        </div>

        <button type="submit" name="create" class="btn btn-primary"> Save patient</button>
        <a href="patients/index/" class="btn btn-outline-secondary">Cancel</a>

    </form>


</div>