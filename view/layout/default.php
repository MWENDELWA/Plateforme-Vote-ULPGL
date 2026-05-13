<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? ''?></title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= $hrefFavcon ?? ''?>">
    <!-- scout Icone-->
    <?php if(isset($scoutIcon)):?>
        <link rel="stylesheet" href="<?= $scoutIcon?>">
    <?php endif;?>
    <?php if(isset($fontAwesome)):?>
        <!-- Font awesome -->
    <link rel="<?= $fontAwesome['rel']?>" href="<?= $fontAwesome['href']?>"
    integrity="<?= $fontAwesome['integrity']?>"
    crossorigin="<?= $fontAwesome['anonymous']?>">
    <?php endif ?>
    <!-- Google fonts  -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&family=Ubuntu:wght@300;400;700&display=swap" rel="stylesheet">
        <!-- Bootstrap links -->
        <?php if(isset($boostrap)):?>
        <link href=<?= $boostrap['href']?>
        rel=<?= $boostrap['rel'] ?>
        integrity=<?= $boostrap['integrity'] ?> 
        crossorigin=<?= $boostrap["anonymous"]?>>
        <?php endif ?>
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
    <?= $pageJavaScript ??""?>
    <?= $pageScriptFront??""?>
    </body>
</html>