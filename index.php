<?php
$pageTitle = 'Menu della Settimana';
require_once __DIR__ . '/includes/header.php';

$menu       = getMenuAttivo();
checkCarrelloMenu($menu);
$menuAperto = isMenuAperto($menu);
$chiusura   = getChiusuraOrdini($menu);
?>

<?php if (!$menu): ?>
    <!-- Nessun menu pubblicato -->
    <div class="hero-section text-center">
        <i class="bi bi-clock-history" style="font-size:3rem;opacity:.8"></i>
        <h1 class="mt-3">Torna presto!</h1>
        <p class="lead mb-0">
            Il menu settimanale non è ancora disponibile.<br>
            Ogni mercoledì pubblichiamo i prodotti della settimana.
        </p>
    </div>

<?php else: ?>

    <!-- === BANNER STATO ORDINI === -->
    <?php if ($menuAperto): ?>
        <?php $chiusuraISO = $chiusura->format('c'); ?>
        <div class="banner-aperto d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 mb-4">
            <div>
                <span class="badge bg-success fs-6 me-2"><i class="bi bi-unlock-fill"></i> Ordini aperti</span>
                <span class="text-dark">Hai tempo fino a <strong><?= formatDataOra($chiusura) ?></strong></span>
            </div>
            <div id="countdown" data-deadline="<?= htmlspecialchars($chiusuraISO) ?>" class="countdown-box px-3 py-2">
                <!-- Popolato da JS -->
            </div>
        </div>
    <?php else: ?>
        <div class="banner-chiuso mb-4">
            <i class="bi bi-lock-fill me-2"></i>
            <strong>Ordini chiusi.</strong>
            Gli ordini per questa settimana sono terminati il <strong><?= formatDataOra($chiusura) ?></strong>.
            Puoi consultare il menu, ma non puoi ordinare fino al prossimo mercoledì.
        </div>
    <?php endif; ?>

    <!-- === HEADER MENU === -->
    <div class="hero-section mb-4">
        <h1 class="mb-1">
            <i class="bi bi-basket2-fill me-2"></i>Menu della Settimana
        </h1>
        <p class="mb-0 opacity-75">
            Pubblicato il <strong><?= formatData($menu['DataPubblicazione']) ?></strong>
        </p>
    </div>

    <?php $prodotti = getProdottiMenu($menu['idMenu']); ?>

    <?php if (empty($prodotti)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>Nessun prodotto disponibile in questo menu.
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($prodotti as $prod): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card card-prodotto h-100">

                        <!-- Placeholder immagine -->
                        <div class="card-img-wrapper">
                            <div class="card-img-placeholder">
                                <i class="bi bi-basket2"></i>
                            </div>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title mb-1"><?= sanitize($prod['NomeProdotto']) ?></h6>

                            <?php if (!empty($prod['Descrizione'])): ?>
                                <p class="card-text text-muted small flex-grow-1">
                                    <?= sanitize($prod['Descrizione']) ?>
                                </p>
                            <?php else: ?>
                                <div class="flex-grow-1"></div>
                            <?php endif; ?>

                            <div class="d-flex justify-content-between align-items-center mt-2 mb-2">
                                <span class="prezzo"><?= formatPrezzo((float)$prod['Prezzo']) ?></span>
                            </div>

                            <?php if ($menuAperto): ?>
                                <form action="<?= SITE_URL ?>/carrello/aggiungi.php" method="POST" class="mt-1">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="prodotto_id" value="<?= (int)$prod['idProdotto'] ?>">
                                    <input type="hidden" name="menu_id"     value="<?= (int)$menu['idMenu'] ?>">
                                    <div class="d-flex gap-1">
                                        <div class="qty-control flex-grow-1">
                                            <button type="button" class="btn btn-sm btn-outline-secondary qty-minus" aria-label="Diminuisci">−</button>
                                            <input type="number" name="quantita" value="1" min="1" max="99" data-max="99">
                                            <button type="button" class="btn btn-sm btn-outline-secondary qty-plus" aria-label="Aumenta">+</button>
                                        </div>
                                        <button type="submit" class="btn btn-sm btn-bread btn-aggiungi" title="Aggiungi al carrello">
                                            <i class="bi bi-cart-plus"></i>
                                        </button>
                                    </div>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-sm btn-outline-secondary w-100 mt-1" disabled>
                                    <i class="bi bi-lock me-1"></i>Ordini chiusi
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
