<?php
    require 'header.php';
	include("include.php");
?>
<div id="liste-oeuvres">
    <?php
	$resultat = mysqli_query($connexion, "SELECT * FROM oeuvres");
	while($oeuvre=mysqli_fetch_assoc($resultat)){
        echo "
		<article class='oeuvre'>
            <a href='oeuvre.php?id=".$oeuvre['id']."'>
                <img src='".$oeuvre['image']."' alt='".$oeuvre['titre']."'>
                <h2>".$oeuvre['titre']."</h2>
                <p class='description'>".$oeuvre['artiste']."</p>
            </a>
        </article>";
     } ?>
</div>
<?php require 'footer.php'; ?>
