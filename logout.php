<?php
session_start();

// Destruir a sessão do administrador (logout)
session_destroy();

// Redirecionar para a página de login
header("Location: login.php");
exit;
?>
