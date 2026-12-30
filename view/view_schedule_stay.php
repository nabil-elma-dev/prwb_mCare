<?php 
/*
 * @var string $web_root
 * @var Employee $user
 * @var Patient $patient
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

        <section class="schedule-head">
            <h4> Schedule hospitalization </h4>
            <p> Create a stay in your service. Bed stays unassigned (use Change bed afterwards). Overlapping stays for the same patient are refused.</p>

            <form>
                
            </form>
        </section>
    </div>    

    
</body>
</html>