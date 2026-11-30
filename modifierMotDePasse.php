<?php 
	// cette instruction doit toujours être la première ligne du code pour fonctionner!!!!!!!!!!!!!
	session_start();
	// inclusion des paramètres et de la bibliothéque de fonctions ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_parametres.php');
    // connexion du serveur web à la base MySQL ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_connexion.php');
	include_once ('include/codeAleatoire.php');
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
        <?php
			if (isset($_GET['action'])&& $_GET['action']=="modifier")
			{
				$mdp1 = $_POST['nouvMdp'];
				$mdp2 = $_POST['confNouvMdp'];
				$mdp = md5($mdp1);
				$verifExistCode = verifExistCode($mdp);
				if ($verifExistCode == true)
				{
					?>
        <script>
            window.alert("Le mot de passe est identique à l'ancien mot de passe !");
        </script><?php
				}
				// vérifie si le mot de passe est identique à l'ancien
				elseif($mdp1 == $mdp2)
				{
					$mdp1 = md5($mdp1);
                    $nom = $_SESSION['nom'];
					$req_pre = $cnx->prepare("Update mrbs_users set password = :mdp1 where name=:name;");
					$req_pre->bindValue(':name', $nom, PDO::PARAM_STR);
					$req_pre->bindValue(':mdp1', $mdp1, PDO::PARAM_STR);
					$req_pre->execute();
					?>
        <script>
            window.alert("Le mot de passe a bien été changé !");
        </script><?php
					//header("Location:modifierMotDePasse.php");
				}
				else{?>
        <div>
            <script>
                window.alert("Les mots de passe sont incorrects !");
            </script>
        </div>
        <?php
                }
            }
			$level = $_SESSION['level'];
			if ($level == 'admin')
            {
		?>
       
        <?php
        }
       ?>
         <br />
        <br />
        <br />
        <center>
            <?php	$nom = $_SESSION['nom'];?>
            <h3>Modifier son mot de passe</h3>

            <form action="modifierMotDePasse.php?action=modifier" method="post">
                <table>
                    <tr>
                        <td>Nouveau mot de passe : </td>
                        <td> <input type="password" name="nouvMdp" required></td>
                    </tr>
                    <tr>
                        <td>Confirmer mot de passe : </td>
                        <td> <input type="password" name="confNouvMdp" required></td>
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