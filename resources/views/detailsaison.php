<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <link rel='stylesheet' href="<?php echo url('/'); ?>/css/style.css" />
    </head>
    <body>
        <div id="pagewidth" >
            <div id="header"><h1>Laravel - mon application</h1></div>
            <div id="maincol"><h2>Tp3bis. Contexte Saison</h2>
                <ul>
            <?php foreach($lesaliments as $unAliment): ?>
                <li>
                    <?php echo $unAliment->libelleAl; ?> - 
                    <?php echo $unAliment->prix; ?> € 
                    (Stock : <?php echo $unAliment->stockAl; ?>)
                </li>
            <?php endforeach; ?>
        </ul>
            </div>
            <div id="leftcol"> <h2>Menu</h2>
                <ul>
                    <?php include('menuV.php'); ?>
                </ul>
            </div>
        </div>
    </body>
</html>