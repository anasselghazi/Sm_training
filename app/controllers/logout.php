<?php

session_start();

// 1. Délester toutes les variables de session
$_SESSION = array();

// 2. Détruire le cookie de session si existant
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Détruire la session completely
session_destroy();

// 4. Redirection vers la page d'accueil (Welcome Page)
header("Location: ../../index.php");
exit;