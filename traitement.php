<?php
include("include.php");
setcookie("titre", $_POST['titre'], time()+3600);
setcookie("artiste", $_POST['artiste'], time()+3600);
setcookie("image", $_POST['image'], time()+3600);
setcookie("description", $_POST['description'], time()+3600);
/*image*/
if(!filter_var($_POST['image'],FILTER_VALIDATE_URL)){
	echo"<font color='red'>Entrez un lien image correct </font></br><a href='ajouter.php'>Retourner au formulaire</a>";
	exit();
}
$image= htmlspecialchars($_POST['image']);
/**/
/*description*/
if(strlen($_POST['description'])<3){
	echo"<font color='red'>Entrez une description correcte </font></br><a href='ajouter.php'>Retourner au formulaire</a>";
	exit();
}
$description= htmlspecialchars($_POST['description']);
/**/
/*artiste*/
if (!preg_match('/^[A-Za-zÀ-ÖØ-öø-ÿ]+(?:[- ][A-Za-zÀ-ÖØ-öø-ÿ]+)*$/u', $_POST['artiste'])) {
	echo"<font color='red'>Entrez un nom correct </font></br><a href='ajouter.php'>Retourner au formulaire</a>";
    exit;
}
/**/
$artiste= htmlspecialchars($_POST['artiste']);
/*titre*/
if(empty($_POST['titre'])){
	echo "<font color='red'>ERREUR : tous les champs n'ont pas été renseignés!</font></br><a href='ajouter.php'>Retourner au formulaire</a>";
	exit();
}
$titre = htmlspecialchars($_POST['titre']);
/**/
$bdd = $connexion;
$insert = $bdd->prepare("INSERT INTO oeuvres (image,titre,artiste,description) VALUES (?,?,?,?)");
$insert->bind_param("ssss", $image, $titre, $artiste, $description);
$insert->execute();
header('Location: index.php');
?>