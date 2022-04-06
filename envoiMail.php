<?php
	// appel de la classe outils
	include ("include/Outils.class.php");
	
	//destinataire
	$emaile = $_POST['mail'];
	
	//objet
	$objet = $_POST['objet'];
	
	//message
	$message = $_POST['message'];
	
	//emetteur
	$emetteur = "delasalle.sio.crib@gmail.com";
	
	// envoi du mail : destinataire, objet, message, émetteur
	$long = sizeof($emaile);
	for($i = 0; $i <= $long; $i++){
		$email = $emaile[$i];
		Outils::envoyerMail ($email, $objet, $message, $emetteur ) ;
	}
	
	// retour à la page d'accueil
	header("Location: gestion.php");
?>