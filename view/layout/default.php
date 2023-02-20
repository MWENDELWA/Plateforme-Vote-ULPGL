<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? ''?></title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="#">
    <!-- Google fonts  -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&family=Ubuntu:wght@300;400;700&display=swap" rel="stylesheet">
    <!-- Custom css file link  -->
    <?php if(isset($styles)): ?>
    <?php foreach($styles as $style):?>
    <link rel="stylesheet" href="<?= $style?>">
    <?php endforeach ?>
    <?php else: ?>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <?php endif ?>
</head>
<body>
    <?= $content ?>
    </body>
</html>