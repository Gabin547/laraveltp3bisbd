<!-- CHOIX DE LA SAISON POUR VOIR SES DETAILS  -->

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <link rel='stylesheet' href="<?php echo url('/'); ?>/css/style.css" />
    </head>
    <body>
        <div id="pagewidth" >
            <div id="header"><h1>Laravel - mon application</h1></div>
            <div id="maincol"><h2>Tp3. Contexte COMMANDE</h2>
                <form action="lacchoisie" method="POST">
                    <input type="hidden" name="_token" value="<?php echo csrf_token()?>"/>
                    
                    <ul>
                        <?php foreach($enregAll as $uneligne): ?>
                            <a href="<?php echo url('/alimentparsaison/' . $uneligne->idSais); ?>">
                                <?php echo $uneligne->libelleSais; ?>
                            </a><br>
                        <?php endforeach; ?>

                    </ul>
                <br><br>
            </form>
            </div>
            <div id="leftcol"> <h2>Menu</h2>
                <ul>
                    <?php include('menuV.php'); ?>
                </ul>
            </div>
        </div>
    </body>
</html>
