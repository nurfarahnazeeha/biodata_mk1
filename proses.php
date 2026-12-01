<?php
session_start(); // Always start session at the top

// Get data from the form and save into session
$_SESSION['nama']    = $_POST['nama'];
$_SESSION['matrik']  = $_POST['matrik'];
$_SESSION['kelas']   = $_POST['kelas'];
$_SESSION['jantina'] = $_POST['jantina'];
$_SESSION['telefon'] = $_POST['telefon'];
$_SESSION['alamat']  = $_POST['alamat'];

// Go to papar.php to show the saved data
header("Location: papar.php");
exit();
?>
