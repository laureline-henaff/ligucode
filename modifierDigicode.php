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
    </div>

    <div id="menu">
        <?php include("menu.php"); ?>
    </div>

    <div id="pagegestionD">
        <?php
			
			if (isset($_GET['action'])&& $_GET['action']=="modification")
			{
				$digiActuel = $_POST['digiActuel'];
				$nvDigi1 = $_POST['nvDigi1'];
				$nvDigi2 = $_POST['nvDigi2'];
				$id = 1;
				$req_pre = $cnx->prepare("SELECT * FROM mrbs_digicode WHERE id=:id;");
				$req_pre->bindValue(':id', $id, PDO::PARAM_STR);
				$req_pre->execute();
				//le résultat est récupéré sous forme d'objet
				$resultat=$req_pre->fetch(PDO::FETCH_OBJ);
				$digi = $resultat->numDigicode;
				// le digicode actuel saisi doit correspondre à celui enregistré
				if ($digiActuel != $digi) {
					?>
        <script>
            window.alert("Le digicode actuel est incorrect !");
        </script>
        <?php
				}
				elseif ($nvDigi1 != $nvDigi2) {
					?>
        <script>
            window.alert("Les nouveaux digicodes ne sont pas identiques !");
        </script>
        <?php
				}
				elseif ($digi == $nvDigi2) {
					?>
        <script>
            window.alert("Le digicode est le même que l'ancien !");
        </script>
        <?php
				}
				else {
					$nvDigi = $nvDigi2;
					$req_pre = $cnx->prepare("Update mrbs_digicode set numDigicode = :nvDigi where id=:id;");
					$req_pre->bindValue(':id', $id, PDO::PARAM_STR);
					$req_pre->bindValue(':nvDigi', $nvDigi, PDO::PARAM_STR);
					$req_pre->execute();
					header("Location:accueil.php");
				}
			}
			?>
        <br />

        <form action="modifierDigicode.php?action=modification" method="post">
            <br /><br />
            <center>
                <h3>Digicode actuel :</h3>
                <input type="text" name="digiActuel" maxlength=6 required>
                <br />
                <br />
                <h3>Nouveau digicode :</h3>
                <input type="text" name="nvDigi1" maxlength=6 pattern="[0-9A-F]{6}" required>
                <br />
                <br />
                <h3>Confirmer nouveau digicode :</h3>
                <input type="text" name="nvDigi2" maxlength=6 pattern="[0-9A-F]{6}" required>
                <br /><br />
                <input type="submit" value="Changer digicode">
            </center>
        </form>
    </div>
</body>
</html>