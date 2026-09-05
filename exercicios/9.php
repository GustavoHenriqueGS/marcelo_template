<?php
$servidorEmManutencao = true;
$usuarioAdmin = false;

if (!$servidorEmManutencao || $usuarioAdmin) {
	echo "Acesso permitido";
} else {
	echo "Acesso bloqueado";
}
?>
