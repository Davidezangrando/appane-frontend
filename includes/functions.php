<?php
require_once __DIR__ . '/../config/database.php';

// --- CSRF ---
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(generateCsrfToken()) . '">';
}

function verifyCsrfToken(): bool {
    return !empty($_POST['csrf_token'])
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

// --- Sanitizzazione ---
function sanitize(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

// --- Flash messages ---
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function renderFlash(): string {
    if (empty($_SESSION['flash'])) return '';
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $bsType = $flash['type'] === 'error' ? 'danger' : $flash['type'];
    return '<div class="alert alert-' . $bsType . ' alert-dismissible fade show" role="alert">'
        . sanitize($flash['message'])
        . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

// --- Menu attivo ---
// Restituisce il menu pubblicato più recente (DataPubblicazione <= oggi)
function getMenuAttivo(): ?array {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT * FROM tMenu
        WHERE DataPubblicazione <= CURDATE()
        ORDER BY DataPubblicazione DESC
        LIMIT 1
    ");
    $stmt->execute();
    return $stmt->fetch() ?: null;
}

// Calcola la data/ora di chiusura ordini:
// il giorno dopo la pubblicazione (giovedì) alle 23:59:59
function getChiusuraOrdini(?array $menu): ?DateTimeImmutable {
    if (!$menu) return null;
    $tz = new DateTimeZone('Europe/Rome');
    $pub = new DateTimeImmutable($menu['DataPubblicazione'], $tz);
    return $pub->modify('+1 day')->setTime(23, 59, 59);
}

// Controlla se gli ordini sono attualmente aperti (mercoledì-giovedì 23:59)
function isMenuAperto(?array $menu): bool {
    if (!$menu) return false;
    $tz      = new DateTimeZone('Europe/Rome');
    $now     = new DateTimeImmutable('now', $tz);
    $pub     = new DateTimeImmutable($menu['DataPubblicazione'], $tz);
    $chiusura = getChiusuraOrdini($menu);
    return $now >= $pub && $now <= $chiusura;
}

// --- Prodotti del menu ---
function getProdottiMenu(int $menuId): array {
    $db = getDB();
    $stmt = $db->prepare("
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
function getCarrelloCount(): int {
    if (empty($_SESSION['carrello'])) return 0;
    return array_sum(array_column($_SESSION['carrello'], 'quantita'));
}

function svuotaCarrello(): void {
    $_SESSION['carrello'] = [];
    unset($_SESSION['carrello_menu_id']);
}

function checkCarrelloMenu(?array $menu): void {
    if (!$menu) { svuotaCarrello(); return; }
    if (isset($_SESSION['carrello_menu_id']) && $_SESSION['carrello_menu_id'] !== $menu['idMenu']) {
        svuotaCarrello();
    }
}

// --- Formattazione ---
function formatPrezzo(float $prezzo): string {
    return '€ ' . number_format($prezzo, 2, ',', '.');
}

function formatData(string $data): string {
    return (new DateTimeImmutable($data))->setTimezone(new DateTimeZone('Europe/Rome'))->format('d/m/Y');
}

function formatDataOra(DateTimeImmutable $dt): string {
    return $dt->setTimezone(new DateTimeZone('Europe/Rome'))->format('d/m/Y \a\l\l\e H:i');
}

function redirect(string $url): void {
    header('Location: ' . SITE_URL . $url);
    exit;
}
