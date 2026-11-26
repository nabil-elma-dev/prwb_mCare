<?php
/**
 * @var string $web_root
 * @var string $error
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Error</title>
    <base href="<?= $web_root ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-4">
        <h1 class="mb-4">Error</h1>
        <?php /* nl2br après e() : Tools::abort() peut joindre le message et la trace, donc plusieurs lignes. En HTML, ces retours à la ligne disparaissent. nl2br les change en <br> une fois le texte échappé. false garde la forme <br>. Un message d'une seule ligne ne change pas d'aspect. */ ?>
        <div class="alert alert-danger"><?= nl2br(e($error), false) ?></div>
    </div>
</body>
</html>
