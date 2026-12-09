<?php
/**
 * @var string $web_root
 * @var Employee $user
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
        
    <?php include "card_time.html" ?>
    <?php include "card_main.html" ?>
    
        <div class="d-flex align-items-center mb-4 gap-2">

            <h1 class="fs-2">My patients</h1>    
        
            <?php if ($user->is_nurse()): ?>
                <a href= "" class="btn btn-primary">New patient</a>
                <a href= "" class="btn btn-light border-primary">Schedule stay</a>
            <?php endif; ?>
        </div>

        <div>
            <span>Current stays and admissions within the next 24 hours.</span>
        </div>
        
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>NISS</th>
                    <th>Admission</th>
                    <th>Planned discharge</th>
                    <th>Room / bed</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php for($i = 0; $i <12; $i++): ?>
                    <tr>
                        <td>xxxxxxxxx</td>
                        <td>xxxxxxxxx</td>
                        <td>xxxxxxxxx</td>
                        <td>xxxxxxxxx</td>
                        <td>xxxxxxxxx</td>
                        <td>xxxxxxxxx</td>
                        <td><a href= "" class="btn btn-primary">Open</a></td>
                    </tr>
                <?php endfor; ?>
            </tbody>
        </table>
    </div>
</body>
</html>