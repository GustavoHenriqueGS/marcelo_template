<?php
$emailEnviado = "<script>alert('hack')</script>";

$emailSeguro = htmlspecialchars(
	$emailEnviado ?? "visitante@anonimo.com",
	ENT_QUOTES,
	"UTF-8"
);

echo $emailSeguro;
?>
