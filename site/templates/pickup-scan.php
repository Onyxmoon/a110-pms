<?php snippet('layout', slots: true) ?>

<?php slot('head') ?>
<style>
/* === Transitions === */
:root,
body {
  transition: background-color 0.6s ease, color 0.6s ease;
}

.scanner-status,
button,
input,
textarea,
select,
aside.alert {
  transition: background-color 0.6s ease, color 0.6s ease, border-color 0.6s ease;
}

.scanner-footer .logo img,
.empty-state img {
  transition: filter 0.6s ease;
}

/* === Dark Mode === */
html.force-dark-mode {
  --hsfl-foreground: var(--hsfl-white);
  --hsfl-foreground-100: var(--hsfl-white-100);
  --hsfl-background: var(--hsfl-black);
  --hsfl-success: var(--hsfl-lightblue);
}

@media (prefers-color-scheme: dark) {
  .scanner-footer .logo img,
  .empty-state img {
    filter: invert();
  }
}

html.force-dark-mode .scanner-footer .logo img,
html.force-dark-mode .empty-state img {
  filter: invert();
}

/* === Hidden Elements === */
nav.user,
footer,
body > div > main > h1,
body > div > main > .alert {
  display: none;
}

/* Hidden scanner input (always focused for barcode scanner) */
.scanner-input {
  position: absolute;
  left: -9999px;
  width: 1px;
  height: 1px;
}

/* Scanner status indicator */
.scanner-status {
  padding: 1.5rem;
  margin-top: 1.5rem;
  margin-bottom: 1rem;
  background: var(--hsfl-foreground);
  color: var(--hsfl-background);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1.5rem;
  flex-shrink: 0;
}

.scanner-status-text {
  text-align: left;
}

.scanner-status-text h2 {
  margin-top: 0;
  margin-bottom: 0;
}

.scanner-status-text p {
  margin: 0;
}

.scanner-status-icon {
  flex-shrink: 0;
  width: 4rem;
  height: 4rem;
}

.scanner-status-icon svg {
  width: 100%;
  height: 100%;
  fill: var(--hsfl-background);
}

/* Scanned orders section */
.scanned-orders {
  display: flex;
  flex-direction: column;
  flex: 1;
  min-height: 0;
  overflow: hidden;
  margin-bottom: 1rem;
  margin-left: 0.25rem;
}

.scanned-orders h2 {
  margin-top: 1rem;
  margin-bottom: 1rem;
  flex-shrink: 0;
}

.scanned-orders ul.orders {
  flex: 1;
  overflow-y: auto;
  margin: 0;
  padding: 0;
}

/* Order details grid - extends base styles from central CSS */
.scanned-orders dl.order-details {
  grid-template-columns: repeat(1, 1fr);
}

.scanned-orders dl.order-details > div {
  display: flex;
  flex-direction: column;
}

.scanned-orders dl.order-details > div:last-child {
  align-items: flex-end;
}

@media (min-width: 30rem) {
  .scanned-orders dl.order-details {
    grid-template-columns: minmax(8rem, auto) minmax(10rem, auto) 1fr;
  }
}

@media (min-width: 50rem) {
  .scanned-orders dl.order-details {
    grid-template-columns: minmax(8rem, auto) minmax(10rem, auto) 1fr minmax(8rem, auto);
  }
}

/* Alert container - always reserves space */
.alert-container {
  min-height: 3.3rem;
  padding: 0;
  margin: 0;
  flex-shrink: 0;
}

.alert-container aside.alert {
  margin: 0;
  padding: 0.85rem 1.5rem;
  transition: opacity 0.5s ease-out;
}

.alert-container aside.alert.fade-out {
  opacity: 0;
}

/* Touch-friendly buttons */
button {
  min-height: 3.5rem;
  padding: 0.75rem 1.5rem;
  font-size: 1.1rem;
  cursor: pointer;
  margin-top: 0;
}

/* Make main a flex container to push footer down */
main {
  display: flex !important;
  flex-direction: column !important;
  height: calc(100vh - 3.6rem) !important;
  max-height: calc(100vh - 3.6rem) !important;
}

/* Content grows to fill space */
main > div {
  display: flex;
  flex-direction: column;
  height: 100%;
  min-height: 0;
}

/* Custom footer for scanner */
.scanner-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-top: auto;
}

.scanner-footer .actions {
  margin-bottom: 1rem;
}

.scanner-footer .actions button {
  min-height: 4rem;
  padding: 1rem 1.5rem;
  font-size: 1.2rem;
  margin-top: 1rem;
}

.scanner-footer .logo {
  display: flex;
  align-items: center;
}

.scanner-footer .logo img {
  display: block;
  width: 10rem;
}

/* === Media Queries === */
@media (max-width: 50rem) {
  .scanner-footer .logo {
    display: none;
  }
}

/* === Empty State === */
.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.empty-state img {
  max-width: 28rem;
  width: 100%;
  height: auto;
  margin-top: 3rem;
}
</style>

<script>

(function() {
  function checkAndApplyDarkMode() {
    const hour = new Date().getHours();

    if (hour >= 17 || hour <= 7) {
      document.documentElement.classList.add('force-dark-mode');
    } else {
      document.documentElement.classList.remove('force-dark-mode');
    }
  }

  // Apply immediately
  checkAndApplyDarkMode();

  // Check every minute
  setInterval(checkAndApplyDarkMode, 50);
})();
</script>
<?php endslot() ?>

<?php slot() ?>
<div>
  <form method="POST" id="scanForm">
    <input
      type="text"
      name="orderId"
      id="scannerInput"
      class="scanner-input"
      autocomplete="off"
      autofocus
    >
    <input type="hidden" name="action" value="scan">
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
  </form>

  <div class="scanner-status">
    <div class="scanner-status-text">
      <h2>Selbstabholung | Self Service Pickup</h2>
      <p>Bitte Aufträge mit dem Scanner erfassen und die Abholung bestätigen</p>
    </div>
    <div class="scanner-status-icon">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-qr-code-scan" viewBox="0 0 16 16">
        <path d="M0 .5A.5.5 0 0 1 .5 0h3a.5.5 0 0 1 0 1H1v2.5a.5.5 0 0 1-1 0zm12 0a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-1 0V1h-2.5a.5.5 0 0 1-.5-.5M.5 12a.5.5 0 0 1 .5.5V15h2.5a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5v-3a.5.5 0 0 1 .5-.5m15 0a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1 0-1H15v-2.5a.5.5 0 0 1 .5-.5M4 4h1v1H4z"/>
        <path d="M7 2H2v5h5zM3 3h3v3H3zm2 8H4v1h1z"/>
        <path d="M7 9H2v5h5zm-4 1h3v3H3zm8-6h1v1h-1z"/>
        <path d="M9 2h5v5H9zm1 1v3h3V3zM8 8v2h1v1H8v1h2v-2h1v2h1v-1h2v-1h-3V8zm2 2H9V9h1zm4 2h-1v1h-2v1h3zm-4 2v-1H8v1z"/>
        <path d="M12 9h2V8h-2z"/>
      </svg>
    </div>
  </div>

  <div class="alert-container">
    <?php if ($error): ?>
      <aside class="alert alert--red">
        <p><?= esc($error) ?></p>
      </aside>
    <?php endif ?>

    <?php if ($success): ?>
      <aside class="alert alert--purple">
        <p><?= esc($success) ?></p>
      </aside>
    <?php endif ?>
  </div>

  <div class="scanned-orders">
    <?php if (empty($scannedOrders)): ?>
      <div class="empty-state">
        <?php if ($asset = asset('assets/images/scan.svg')): ?>
          <img src="<?= $asset->url() ?>" alt="Keine Aufträge gescannt">
        <?php endif ?>
      </div>
    <?php else: ?>
      <h2><?= count($scannedOrders) ?> <?= count($scannedOrders) > 1 ? "erfasste Aufträge" : "erfasster Auftrag" ?></h2>
      <ul class="orders">
        <?php foreach ($scannedOrders as $order): ?>
          <li>
            <dl class="order-details">
              <div>
                <dt>Auftrag</dt>
                <dd><?= esc($order['id']) ?></dd>
              </div>
              <div>
                <dt>Eingereicht über</dt>
                <dd><?= esc($order['client']) ?></dd>
              </div>
              <div>
                <dt>Produkt</dt>
                <dd><?= esc($order['format']) ?></dd>
              </div>
              <div>
                <dd>
                  <form method="POST">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="orderId" value="<?= esc($order['id']) ?>">
                    <input type="hidden" name="csrf" value="<?= csrf() ?>">
                    <button type="submit">
                      Entfernen
                    </button>
                  </form>
                </dd>
              </div>
            </dl>
          </li>
        <?php endforeach ?>
      </ul>

    <?php endif ?>
  </div>

  <div class="scanner-footer">
    <div class="logo">
      <?php if ($asset = asset('assets/images/logo.svg')): ?>
        <img src="<?= $asset->url() ?>" alt="Hochschule Flensburg">
      <?php else: ?>
        <span>Hochschule Flensburg</span>
      <?php endif ?>
    </div>
    <?php if (!empty($scannedOrders)): ?>
    <div class="actions">
      <form method="POST">
        <input type="hidden" name="action" value="confirm">
        <input type="hidden" name="csrf" value="<?= csrf() ?>">
        <button
          type="submit"
        >
          Abholung bestätigen
        </button>
      </form>
    </div>
    <?php else: ?>
    <span></span>
    <?php endif ?>
  </div>

</div>

<script>
// Keep scanner input focused at all times
document.addEventListener('DOMContentLoaded', function() {
  const scannerInput = document.getElementById('scannerInput');
  const scanForm = document.getElementById('scanForm');

  // Autofocus scanner input
  function focusScanner() {
    if (document.activeElement !== scannerInput) {
      scannerInput.focus();
    }
  }

  // Initial focus
  focusScanner();

  // Scroll orders list to bottom on page load
  const ordersList = document.querySelector('.scanned-orders ul.orders');
  if (ordersList) {
    ordersList.scrollTop = ordersList.scrollHeight;
  }

  // Re-focus on any click
  document.addEventListener('click', function(e) {
    // Don't refocus if clicking on a button or form element
    if (!e.target.matches('button, input[type="submit"]')) {
      setTimeout(focusScanner, 10);
    }
  });

  // Re-focus after blur
  scannerInput.addEventListener('blur', function() {
    setTimeout(focusScanner, 10);
  });

  // Auto-submit form when Enter is pressed (scanner sends Enter)
  scannerInput.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      if (scannerInput.value.trim()) {
        scanForm.submit();
      }
    }
  });

  // Periodically ensure focus
  setInterval(focusScanner, 500);

  // Auto-hide alerts after 30 seconds
  const alerts = document.querySelectorAll('aside.alert');
  alerts.forEach(function(alert) {
    setTimeout(function() {
      alert.classList.add('fade-out');
      setTimeout(function() {
        alert.remove();
      }, 500); // Remove after fade-out transition completes
    }, 3000);
  });
});
</script>
<?php endslot() ?>