<?php
ini_set("session.gc_maxlifetime", "18000");
ini_set("session.cookie_lifetime", "0");
ini_set("display_errors",0);error_reporting(0);
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$connexion = new mysqli('localhost','root','','artbox');
if ($connexion->connect_errno) {
	die("Erreur de connexion : " . $connexion->connect_error);
}
?>