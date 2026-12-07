<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="UNC ECULLY ET SES ENVIRONS, COMBATTANTS d'hier, d'aujourd'hui ... et de demain ">
    <link rel="shortcut icon" href="img/logogauche.png" type="image/x-icon">
    <title><?=htmlspecialchars($datas['title'] ?? '', ENT_QUOTES, 'UTF-8')?></title>
    <link href="css/framework.css" rel="stylesheet" type="text/css" media="all">
    <link href="css/style.css" rel="stylesheet" type="text/css" media="all">
</head>


<body id="top">
    <?=$content?>
    <script src="js/jquery.min.js"></script>
    <script src="js/jquery.backtotop.js"></script>
    <script src="js/jquery.mobilemenu.js"></script>
</body>

</html>