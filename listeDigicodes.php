<?php 
	// cette instruction doit toujours être la première ligne du code pour fonctionner!!!!!!!!!!!!!
	session_start();
	// inclusion des paramètres et de la bibliothéque de fonctions ("include_once" peut être remplacé par "require_once")
	require_once ('include/_inc_parametres.php');
    // connexion du serveur web à la base MySQL ("include_once" peut être remplacé par "require_once")
	require_once ('include/_inc_connexion.php');
?>
<html lang="fr">

<head>
    <title>Maison des Ligues</title>
    <meta http-equiv=content-type content=text/html charset=utf-8 />
    <link href="./styles/style.css" rel="stylesheet" type="text/css" />
</head>

<body>
    <div id="entete">
        <img src="images/logo.jpg">
    </div>
    <br />
    <div id="menu">
        <?php include("menu.php"); ?>
    </div>

    <div id="pagegestionD">
        <br />
        <br />
        <br />
        <center>
            <h1>
                Liste des digicodes
            </h1>
        </center>
        <center>
            <table id="tabDig">
                <thead>
                    <tr id="tabDig">
                        <td id="tabDig">N° digicode&emsp;</td>

                        <td id="tabDig">Code digicode</td>
                    </tr>
                </thead>


                <?php
							
							//0 = visiteur, 1 = utilisateur et 2 = administrateur
								$resultat = $cnx->query("select * FROM mrbs_digicode;");
								$resultat->setFetchMode(PDO::FETCH_OBJ);
								$ligne = $resultat->fetch();
								while($ligne) { ?>
                <tr id="tabDig">
                    <td id="tabDig"><?php echo ($ligne->id); ?></td>
                    <td id="tabDig"><?php echo ($ligne->numDigicode); ?></td>
                </tr>
                <?php
								$ligne = $resultat->fetch();
								}
								$resultat->closeCursor();

						?>
            </table>
            <br />
            &nbsp;<h3>Modifier votre digicode</h3>
            <form action="listeDigicodes.php?action=modifier" method="post">
                <table>
                    <tr>
                        <td>Digicode actuel : </td>
                        <td> <input type="password" name="mdpActuel" required></td>
                    </tr>
                    <tr>
                        <td>Nouveau digicode : </td>
                        <td> <input type="password" name="nouvMdp" required></td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td><input type="submit" value="Modifier"></td>
                    </tr>
                </table>
            </form>
        </center>
    </div>

</body>

</html>