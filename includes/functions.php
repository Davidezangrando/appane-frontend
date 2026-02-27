<?php
require_once __DIR__ . '/../config/database.php';

// --- Messaggi di sessione ---
function setFlash($tipo, $messaggio) {
    $_SESSION['flash_tipo'] = $tipo;
    $_SESSION['flash_msg']  = $messaggio;
}

// --- Menu attivo ---
// Restituisce il menu pubblicato più recente (DataPubblicazione <= oggi)
function getMenuAttivo() {
    global $conn;
    $stmt = $conn->prepare("
        SELECT * FROM tMenu
        WHERE DataPubblicazione <= CURDATE()
        ORDER BY DataPubblicazione DESC
        LIMIT 1
    ");
    $stmt->execute();
    return $stmt->fetch();
}

// Data/ora di chiusura ordini: il giorno dopo la pubblicazione alle 23:59:59
function getChiusuraOrdini($menu) {
    if (!$menu) return null;
    return date('Y-m-d', strtotime($menu['DataPubblicazione'] . ' +1 day')) . ' 23:59:59';
}

// Controlla se gli ordini sono aperti
function isMenuAperto($menu) {
    if (!$menu) return false;
    $adesso   = date('Y-m-d H:i:s');
    $chiusura = getChiusuraOrdini($menu);
    return $adesso >= $menu['DataPubblicazione'] && $adesso <= $chiusura;
}

// --- Prodotti del menu ---
function getProdottiMenu($menuId) {
    global $conn;
    $stmt = $conn->prepare("
        SELECT p.idProdotto, p.NomeProdotto, p.Descrizione, p.Prezzo
        FROM tProduzione pr
        JOIN tProdotto p ON pr.idProdotto = p.idProdotto
        WHERE pr.idMenu = ?
        ORDER BY p.NomeProdotto
    ");
    $stmt->execute([$menuId]);
    return $stmt->fetchAll();
}

// --- Carrello ---
function getCarrelloCount() {
    if (empty($_SESSION['carrello'])) return 0;
    $totale = 0;
    foreach ($_SESSION['carrello'] as $item) {
        $totale += $item['quantita'];
    }
    return $totale;
}

function svuotaCarrello() {
    $_SESSION['carrello'] = [];
    unset($_SESSION['carrello_menu_id']);
}

function checkCarrelloMenu($menu) {
    if (!$menu) {
        svuotaCarrello();
        return;
    }
    if (isset($_SESSION['carrello_menu_id']) && $_SESSION['carrello_menu_id'] != $menu['idMenu']) {
        svuotaCarrello();
    }
}

// --- Formattazione ---
function formatPrezzo($prezzo) {
    return '€ ' . number_format($prezzo, 2, ',', '.');
}

function formatData($data) {
    return date('d/m/Y', strtotime($data));
}

function formatDataOra($dataora) {
    return date('d/m/Y \a\l\l\e H:i', strtotime($dataora));
}

function redirect($url) {
    header('Location: ' . SITE_URL . $url);
    exit;
}
