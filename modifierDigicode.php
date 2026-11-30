<?php 
	// cette instruction doit toujours être la première ligne du code pour fonctionner!!!!!!!!!!!!!
	session_start();
	// inclusion des paramètres et de la bibliothéque de fonctions ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_parametres.php');
    // connexion du serveur web à la base MySQL ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_connexion.php');

	// le traitement est fait avant tout affichage HTML pour que la redirection
	// vers l'accueil (header) fonctionne
	// digicode sélectionné dans la liste (aucun par défaut)
	$idChoisi = isset($_POST['idDigicode']) ? $_POST['idDigicode'] : null;
	// message d'erreur à afficher (aucun par défaut)
	$message = "";

	if (isset($_GET['action'])&& $_GET['action']=="modification")
	{
		$digiActuel = $_POST['digiActuel'];
		$nvDigi1 = $_POST['nvDigi1'];
		$nvDigi2 = $_POST['nvDigi2'];
		$id = $idChoisi;
		$req_pre = $cnx->prepare("SELECT * FROM mrbs_digicode WHERE id=:id;");
		$req_pre->bindValue(':id', $id, PDO::PARAM_STR);
		$req_pre->execute();
		//le résultat est récupéré sous forme d'objet
		$resultat=$req_pre->fetch(PDO::FETCH_OBJ);
		// le digicode choisi doit exister
		if (!$resultat) {
			$message = "Ce digicode n'existe pas !";
		}
		// le digicode actuel saisi doit correspondre à celui enregistré
		elseif ($digiActuel != $resultat->numDigicode) {
			$message = "Le digicode actuel est incorrect !";
		}
		elseif ($nvDigi1 != $nvDigi2) {
			$message = "Les nouveaux digicodes ne sont pas identiques !";
		}
		elseif ($resultat->numDigicode == $nvDigi2) {
			$message = "Le digicode est le même que l'ancien !";
		}
		else {
			$nvDigi = $nvDigi2;
			$req_pre = $cnx->prepare("Update mrbs_digicode set numDigicode = :nvDigi where id=:id;");
			$req_pre->bindValue(':id', $id, PDO::PARAM_STR);
			$req_pre->bindValue(':nvDigi', $nvDigi, PDO::PARAM_STR);
			$req_pre->execute();
			// retour à l'accueil
			header("Location: accueil.php");
			exit;
		}
	}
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
			// affichage du message d'erreur éventuel
			if ($message != "") { ?>
        <script>
            window.alert(<?php echo json_encode($message); ?>);
        </script>
        <?php } ?>
        <br />

        <form action="modifierDigicode.php?action=modification" method="post">
            <br /><br />
            <center>
                <h3>Digicode à modifier :</h3>
                <select name="idDigicode" required>
                    <option value="">-- Choisir un digicode --</option>
                    <?php
					// liste des digicodes existants
					$lesDigicodes = $cnx->query("SELECT id FROM mrbs_digicode ORDER BY id;");
					foreach ($lesDigicodes->fetchAll(PDO::FETCH_OBJ) as $unDigicode) { ?>
                    <option value="<?php echo htmlspecialchars($unDigicode->id); ?>"<?php if ($idChoisi !== null && $idChoisi == $unDigicode->id) echo ' selected'; ?>>Digicode n° <?php echo htmlspecialchars($unDigicode->id); ?></option>
                    <?php } ?>
                </select>
                <br />
                <br />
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