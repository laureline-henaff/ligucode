<?php 
	// cette instruction doit toujours être la première ligne du code pour fonctionner!!!!!!!!!!!!!
	session_start();
	// inclusion des paramètres et de la bibliothéque de fonctions ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_parametres.php');
    // connexion du serveur web à la base MySQL ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_connexion.php');
?>
<html lang="fr">

<head>
    <title>Maison des Ligues</title>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <link href="./styles/style.css" rel="stylesheet" type="text/css" />
</head>

<body>
    <div id="entete">
        <img src="images/logo.jpg">
        <br/>
    </div>
<br/>
    <div id="menu">
        <?php include("menu.php"); ?>
    </div>
    <div id="pagegestionD">

        <form action="envoyerMessage.php" method="post">
            <br />
            <br />
            <br />
            <center>
                <h2>Nous contacter</h2>
            </center>
            <center>
                <h3>Veuillez choisir des adresses mails</h3>
                <?php
							$resultat = $cnx->query("select email FROM mrbs_users;");
							$resultat->setFetchMode(PDO::FETCH_OBJ);
							$ligne = $resultat->fetch();
						?>
                <select multiple size="6" class="slect" name="mail[]">
                    <?php
							while($ligne) { ?>
                    <option value='<?php echo ($ligne->email);?>'><?php echo ($ligne->email);?></option>
                    <?php 
								$ligne = $resultat->fetch();
							}
								$resultat->closeCursor(); 	
							?>
                </select>
                <br />
                <p>Objet :</p>
                <input type="text" name="objet" required><br><br>
                <p>Message :</p>
                <textarea rows="4" cols="30" name="message" required></textarea><br><br>
                <input type="submit" value="Valider">&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="reset" value="Annuler">
            </center>
        </form>
    </div>
</body>

</html>