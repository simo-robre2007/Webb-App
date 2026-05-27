<?php
session_start();
include('../conf/db_config.php');

/* ============================================================
   Riceve il form "Contatta venditore" dal dettaglio prodotto.
   Manda una mail al venditore (via Brevo API) con Reply-To
   impostato sull'email dell'acquirente, così risposte e
   trattative tornano direttamente fra di loro.
============================================================ */

// 1. Solo utenti loggati possono scrivere
if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

$id_buyer    = (int)$_SESSION['id_utente'];
$id_prodotto = (int)($_POST['id_prodotto'] ?? 0);
$oggetto     = limitaLunghezza($_POST['oggetto']   ?? '', 200);
$messaggio   = limitaLunghezza($_POST['messaggio'] ?? '', 2000);

// 2. Validazione base
if ($id_prodotto <= 0 || $oggetto === '' || $messaggio === '') {
    header("Location: ./dettaglio_prodotto.php?id=$id_prodotto&msg=campiVuoti");
    exit;
}

// 3. Recupero dati del venditore + prodotto
$stmt = $conn->prepare(
    "SELECT p.id_utente_owner, p.nome_prodotto,
            u.email AS email_venditore, u.username AS username_venditore
     FROM prodotti p
     JOIN utenti u ON p.id_utente_owner = u.id_utente
     WHERE p.id_prodotto = ?"
);
$stmt->bind_param("i", $id_prodotto);
$stmt->execute();
$prodotto = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$prodotto) {
    header("Location: /codice/home.php");
    exit;
}

// 4. Blocco l'auto-invio (non puoi scriverti da solo)
if ((int)$prodotto['id_utente_owner'] === $id_buyer) {
    header("Location: ./dettaglio_prodotto.php?id=$id_prodotto");
    exit;
}

// 5. Recupero dati dell'acquirente (per la firma e il Reply-To)
$buyer_stmt = $conn->prepare(
    "SELECT username, nome, cognome, email, indirizzo, anno_scuola
     FROM utenti WHERE id_utente = ?"
);
$buyer_stmt->bind_param("i", $id_buyer);
$buyer_stmt->execute();
$buyer = $buyer_stmt->get_result()->fetch_assoc();
$buyer_stmt->close();

// 6. Costruisco il corpo HTML della mail
$nome_prod         = $prodotto['nome_prodotto'];
$username_seller   = $prodotto['username_venditore'];
$messaggio_html    = nl2br(htmlspecialchars($messaggio));
$buyer_full        = "{$buyer['nome']} {$buyer['cognome']}";
$buyer_school_info = ucfirst($buyer['indirizzo']) . " · " . (int)$buyer['anno_scuola'] . "°";

$html_body = "
<div style='font-family: Inter, sans-serif; color: #1A1A1A;'>
    <h2>Ciao @{$username_seller}!</h2>
    <p><strong>@{$buyer['username']}</strong> ({$buyer_full} — {$buyer_school_info})
       ti ha scritto riguardo al tuo annuncio <strong>{$nome_prod}</strong>:</p>
    <blockquote style='border-left: 4px solid #C8E64B; padding: 10px 14px; margin: 16px 0; background: #FBF7F0; color: #333;'>
        {$messaggio_html}
    </blockquote>
    <p style='color: #666; font-size: 13px;'>
        Per rispondere, clicca <strong>Rispondi</strong> dal tuo client mail.
        La risposta arrivera' direttamente a {$buyer['email']}.
    </p>
    <hr style='border: none; border-top: 1px solid #ddd;'>
    <p style='color: #999; font-size: 12px;'>— SwappITIS</p>
</div>";

// 7. Invio mail via Brevo (HTTPS API)
$api_key = getenv('BREVO_API_KEY');
$from    = getenv('MAIL_FROM');

if (!$api_key || !$from) {
    error_log("MAIL ERROR: BREVO_API_KEY o MAIL_FROM non configurati");
    header("Location: ./dettaglio_prodotto.php?id=$id_prodotto&msg=errInvio");
    exit;
}

$data = [
    'sender'      => ['email' => $from, 'name' => 'SwappITIS'],
    'to'          => [['email' => $prodotto['email_venditore'], 'name' => "@{$username_seller}"]],
    'replyTo'     => ['email' => $buyer['email'], 'name' => $buyer_full],
    'subject'     => '[SwappITIS] ' . $oggetto,
    'htmlContent' => $html_body
];

$ch = curl_init('https://api.brevo.com/v3/smtp/email');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'accept: application/json',
    'api-key: ' . $api_key,
    'content-type: application/json'
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response  = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// 8. Redirect con esito
if ($http_code === 201) {
    header("Location: ./dettaglio_prodotto.php?id=$id_prodotto&msg=inviato");
} else {
    error_log("MAIL ERROR: Brevo ha risposto $http_code -> $response");
    header("Location: ./dettaglio_prodotto.php?id=$id_prodotto&msg=errInvio");
}
exit;
?>
