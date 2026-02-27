<?php
require_once __DIR__ . '/functions.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        setFlash('danger', 'Devi fare il login per accedere a questa pagina.');
        redirect('/auth/login.php');
    }
}

function getUser() {
    if (!isLoggedIn()) return null;
    global $conn;
    $stmt = $conn->prepare("
        SELECT idUtente, Nome, Cognome, NomeVia, NumeroCivico, CAP, NumeroTelefono, Username
        FROM tUtente
        WHERE idUtente = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}
