<?php 
	// cette instruction doit toujours être la première ligne du code pour fonctionner!!!!!!!!!!!!!
	session_start();
	// inclusion des paramètres et de la bibliothéque de fonctions ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_parametres.php');
    // connexion du serveur web à la base MySQL ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_connexion.php');
	// fonctions d'affichage communes
	include_once ('include/mise_en_page.php');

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

	// liste des digicodes existants
	$lesDigicodes = $cnx->query("SELECT id FROM mrbs_digicode ORDER BY id;")->fetchAll(PDO::FETCH_OBJ);

	afficherEntete("Modifier un digicode", 'modifier');
?>
<div class="page-header">
    <div>
        <span class="eyebrow">Digicodes</span>
        <h1 class="page-title">Modifier un digicode</h1>
        <p class="page-subtitle">Choisissez le digicode, saisissez son code actuel puis le nouveau code.</p>
    </div>
    <a class="btn btn-ghost" href="listeDigicodes.php"><?php echo icone('retour'); ?> Liste des digicodes</a>
</div>

<div class="card">
    <div class="card-body">
        <?php
            // affichage du message d'erreur éventuel
            afficherMessage($message);
        ?>
        <form class="form-stack" action="modifierDigicode.php?action=modification" method="post">
            <div class="field">
                <label for="idDigicode">Digicode à modifier</label>
                <select class="input" id="idDigicode" name="idDigicode" required>
                    <option value="">-- Choisir un digicode --</option>
                    <?php foreach ($lesDigicodes as $unDigicode) { ?>
                    <option value="<?php echo e($unDigicode->id); ?>"<?php if ($idChoisi !== null && $idChoisi == $unDigicode->id) echo ' selected'; ?>>Digicode n° <?php echo e($unDigicode->id); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="field">
                <label for="digiActuel">Digicode actuel</label>
                <input class="input input-code" type="text" id="digiActuel" name="digiActuel" maxlength="6" autocomplete="off" required>
            </div>
            <div class="field">
                <label for="nvDigi1">Nouveau digicode</label>
                <input class="input input-code" type="text" id="nvDigi1" name="nvDigi1" maxlength="6" pattern="[0-9A-F]{6}" autocomplete="off" required>
                <span class="hint">6 caractères : chiffres de 0 à 9 et lettres majuscules de A à F.</span>
            </div>
            <div class="field">
                <label for="nvDigi2">Confirmer le nouveau digicode</label>
                <input class="input input-code" type="text" id="nvDigi2" name="nvDigi2" maxlength="6" pattern="[0-9A-F]{6}" autocomplete="off" required>
            </div>
            <div class="form-actions">
                <button class="btn btn-primary" type="submit"><?php echo icone('ok'); ?> Changer le digicode</button>
            </div>
        </form>
    </div>
</div>
<?php afficherPied(); ?>
