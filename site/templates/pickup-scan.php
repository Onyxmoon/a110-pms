<?php snippet('layout', slots: true) ?>

<?php slot('head') ?>
<style>
/* Hide user navigation for pickup scanner */
nav.user {
  display: none;
}

/* Hide original footer completely */
footer {
  display: none;
}

/* Hide original heading */
body > div > main > h1 {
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
  margin-bottom: 1.5rem;
  background: var(--hsfl-foreground);
  color: var(--hsfl-background);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1.5rem;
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
  margin-top: 2rem;
}

.scanned-orders h2 {
  margin-top: 1rem;
  margin-bottom: 1rem;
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
    grid-template-columns: repeat(3, 1fr);
  }
}

@media (min-width: 50rem) {
  .scanned-orders dl.order-details {
    grid-template-columns: repeat(5, 1fr);
  }
}

/* Alert box position fix */
aside.alert {
  margin-top: 1rem;
  transition: opacity 0.5s ease-out;
}

aside.alert.fade-out {
  opacity: 0;
}

/* Touch-friendly buttons */
button {
  min-height: 3rem;
  padding: 0.75rem 1.5rem;
  font-size: 1.1rem;
  cursor: pointer;
}

/* Make main a flex container to push footer down */
main {
  display: flex !important;
  flex-direction: column !important;
  min-height: calc(100vh - 3.6rem) !important;
}

/* Content grows to fill space */
main > div {
  display: flex;
  flex-direction: column;
  flex: 1 0 auto;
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
}

.scanner-footer .logo {
  display: flex;
  align-items: center;
}

.scanner-footer .logo img {
  display: block;
  width: 10rem;
}

/* Hide logo on mobile */
@media (max-width: 50rem) {
  .scanner-footer .logo {
    display: none;
  }
}

@media (prefers-color-scheme: dark) {
  .scanner-footer .logo img {
    filter: invert();
  }
}

/* Empty state */
.empty-state {
  text-align: center;
  padding: 3rem;
  color: var(--hsfl-foreground);
  opacity: 0.6;
}
</style>
<?php endslot() ?>

<?php slot() ?>
<div>
  <!-- Hidden scanner input (always focused) -->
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

  <!-- Scanner status -->
  <div class="scanner-status">
    <div class="scanner-status-text">
      <h2>Selbstabholung bereit</h2>
      <p>Bitte Aufträge mit dem Scanner erfassen und die Abholung bestätigen</p>
    </div>
    <div class="scanner-status-icon">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
        <g>
          <polygon points="4 4 9 4 9 2 2 2 2 9 4 9 4 4"/>
          <polygon points="4 15 2 15 2 22 9 22 9 20 4 20 4 15"/>
          <polygon points="15 2 15 4 20 4 20 9 22 9 22 2 15 2"/>
          <polygon points="20 20 15 20 15 22 22 22 22 15 20 15 20 20"/>
          <rect x="2" y="11" width="20" height="2"/>
        </g>
      </svg>
    </div>
  </div>

  <!-- Scanned orders list -->
  <div class="scanned-orders">
    <?php if (!empty($scannedOrders)): ?>
      <h2>Gescannte Aufträge (<?= count($scannedOrders) ?>)</h2>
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
                <dt>Auflage</dt>
                <dd><?= esc($order['quantity']) ?></dd>
              </div>
              <div>
                <dd>
                  <form method="POST">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="orderId" value="<?= esc($order['id']) ?>">
                    <input type="hidden" name="csrf" value="<?= csrf() ?>">
                    <button type="submit" onclick="return confirm('Auftrag aus der Liste entfernen?')">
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

  <!-- Messages -->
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

  <!-- Custom footer with button and logo -->

  <div class="scanner-footer">
    <?php if (!empty($scannedOrders)): ?>
    <div class="actions">
      <form method="POST">
        <input type="hidden" name="action" value="confirm">
        <input type="hidden" name="csrf" value="<?= csrf() ?>">
        <button
          type="submit"
          onclick="return confirm('<?= count($scannedOrders) ?> Auftrag/Aufträge als abgeholt markieren?')"
        >
          <?= count($scannedOrders) ?> Auftrag/Aufträge als abgeholt bestätigen
        </button>
      </form>
    </div>
    <?php else: ?>
    <span></span>
    <?php endif ?>
    <div class="logo">
      <a href="https://hs-flensburg.de">
        <?php if ($asset = asset('assets/images/logo.svg')): ?>
        <img src="<?= $asset->url() ?>" alt="Hochschule Flensburg">
        <?php else: ?>
        <span>Hochschule Flensburg</span>
        <?php endif ?>
      </a>
    </div>
  </div>

</div>

<script>
// Keep scanner input focused at all times
document.addEventListener('DOMContentLoaded', function() {
  const scannerInput = document.getElementById('scannerInput');
  const scanForm = document.getElementById('scanForm');

  // Auto-focus scanner input
  function focusScanner() {
    if (document.activeElement !== scannerInput) {
      scannerInput.focus();
    }
  }

  // Initial focus
  focusScanner();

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
    }, 30000); // 30 seconds
  });
});
</script>
<?php endslot() ?>