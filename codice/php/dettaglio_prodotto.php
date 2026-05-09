<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');

/* ============================================================
   PAGINA DETTAGLIO PRODOTTO — DA IMPLEMENTARE
   ============================================================

   Cosa deve fare questa pagina:

   1) LEGGERE l'id del prodotto dall'URL
      Esempio: /codice/php/dettaglio_prodotto.php?id=3
      Si recupera con $_GET['id']
      ⚠️ Sanificare: castarlo a (int) o usare prepared statement

   2) FARE LA QUERY al DB con JOIN su utenti
      Per mostrare anche i dati del venditore (username, scuola, anno, indirizzo).

      Esempio:
      $stmt = $conn->prepare(
          "SELECT p.*, u.username, u.nome, u.cognome, u.email,
                  u.indirizzo, u.anno_scuola, u.nome_scuola
           FROM prodotti p
           JOIN utenti u ON p.id_utente_owner = u.id_utente
           WHERE p.id_prodotto = ?"
      );
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $row = $stmt->get_result()->fetch_assoc();

      Se $row e' NULL → die("Prodotto non trovato") oppure redirect.

   3) MOSTRARE NEL MARKUP (usare le classi CSS gia' definite):

      <div class="product-page">
        <a href="../home.php" class="link-back">← Torna agli annunci</a>

        <div class="product-detail">
          <div class="product-media">
            <div class="prod-vis">
              <span class="prod-vis-fallback"><?= prima lettera del nome ?></span>
            </div>
          </div>

          <div class="product-info">
            <h1><?= nome_prodotto ?></h1>
            <div class="price-row">
              <div class="price-big">€<?= prezzo ?></div>
              <span class="price-note">spedizione concordata</span>
            </div>

            <div class="desc">
              <h3>Descrizione</h3>
              <p><?= descrizione ?></p>
            </div>

            <div class="seller-card">
              <div class="seller-avatar"><?= prima lettera username ?></div>
              <div>
                <div class="seller-name">@<?= username ?></div>
                <div class="seller-school"><?= indirizzo ?> · <?= anno_scuola ?>°</div>
              </div>
            </div>

            <div class="actions">
              <a class="btn btn-primary btn-block"
                 href="mailto:<?= email ?>?subject=Interessato a <?= nome_prodotto ?>">
                ✉ Contatta venditore
              </a>
            </div>

            <div class="safety">
              <strong>Incontratevi a scuola.</strong>
              Per la sicurezza, lo scambio avviene durante la ricreazione o l'uscita.
            </div>
          </div>
        </div>
      </div>

   4) RICORDARSI DI:
      - Sanificare TUTTI gli output con htmlspecialchars()
      - Verificare lo $row prima di accedere ai campi (potrebbe essere NULL)
      - Usare number_format($row['prezzo'], 0) o (int) per pulire il prezzo
      - Chiudere $stmt dopo l'uso

   5) NON dimenticare in fondo:
      include('../template/footer.php');

   ============================================================ */

// PLACEHOLDER (da sostituire con la vera query):
$id = (int)($_GET['id'] ?? 0);
?>

<div class="empty">
    <div class="empty-icon">🚧</div>
    <h3>Pagina in costruzione</h3>
    <p>Il dettaglio del prodotto #<?= $id ?> sara' disponibile a breve.</p>
    <p style="margin-top: 12px;">
        <a href="../home.php" class="btn btn-ghost">← Torna alla home</a>
    </p>
</div>

<?php include('../template/footer.php'); ?>