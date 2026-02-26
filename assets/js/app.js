// === AppPane Redo — JavaScript ===

document.addEventListener('DOMContentLoaded', function () {
    initCountdown();
    initQuantityControls();
    initConfirmActions();
});

// --- Countdown Timer ---
function initCountdown() {
    const el = document.getElementById('countdown');
    if (!el) return;

    const deadline = el.dataset.deadline;
    if (!deadline) return;

    const target = new Date(deadline).getTime();

    function update() {
        const diff = target - Date.now();

        if (diff <= 0) {
            el.innerHTML = '<span class="text-danger fw-bold"><i class="bi bi-lock-fill me-1"></i>Ordini chiusi!</span>';
            document.querySelectorAll('.btn-aggiungi').forEach(btn => {
                btn.disabled = true;
                btn.innerHTML = '<i class="bi bi-lock me-1"></i>Chiuso';
            });
            document.querySelectorAll('.qty-control input, .qty-control .btn').forEach(el => {
                el.disabled = true;
            });
            return;
        }

        const days    = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours   = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);

        let html = '';
        if (days > 0) {
            html += '<span class="time-value">' + days + '</span><small class="me-2">g</small>';
        }
        html += '<span class="time-value">' + pad(hours)   + '</span><small class="me-2">h</small>';
        html += '<span class="time-value">' + pad(minutes) + '</span><small class="me-2">m</small>';
        html += '<span class="time-value">' + pad(seconds) + '</span><small>s</small>';

        el.innerHTML = html;
        setTimeout(update, 1000);
    }

    function pad(n) {
        return String(n).padStart(2, '0');
    }

    update();
}

// --- Quantity +/- Controls ---
function initQuantityControls() {
    document.querySelectorAll('.qty-control').forEach(function (control) {
        const input   = control.querySelector('input');
        const btnMinus = control.querySelector('.qty-minus');
        const btnPlus  = control.querySelector('.qty-plus');
        if (!input) return;

        const max = parseInt(input.dataset.max) || 99;

        btnMinus && btnMinus.addEventListener('click', function () {
            let val = parseInt(input.value) || 1;
            if (val > 1) input.value = val - 1;
        });

        btnPlus && btnPlus.addEventListener('click', function () {
            let val = parseInt(input.value) || 1;
            if (val < max) input.value = val + 1;
        });

        input.addEventListener('change', function () {
            let val = parseInt(this.value) || 1;
            if (val < 1)   val = 1;
            if (val > max) val = max;
            this.value = val;
        });
    });
}

// --- Confirm Actions ---
function initConfirmActions() {
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (!confirm(this.dataset.confirm)) e.preventDefault();
        });
    });
}
