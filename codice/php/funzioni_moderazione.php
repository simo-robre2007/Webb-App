<?php
/* ============================================================
   Moderazione contenuti tramite Sightengine API (HTTPS)
   Le credenziali si leggono dalle variabili d'ambiente Railway:
     SIGHTENGINE_USER, SIGHTENGINE_SECRET
============================================================ */

/**
 * Controlla un testo (titolo/descrizione).
 * Ritorna true se il testo è OK, false se contiene contenuti vietati.
 * Se l'API non è configurata o non risponde → ritorna true (fail-open).
 */
function moderaTesto(string $testo): bool {
    if (trim($testo) === '') return true;

    $user   = getenv('SIGHTENGINE_USER');
    $secret = getenv('SIGHTENGINE_SECRET');
    if (!$user || !$secret) return true; // moderazione non configurata → passa

    $params = http_build_query([
        'text'       => $testo,
        'lang'       => 'it',
        'mode'       => 'ml',   // machine learning: capisce il contesto, non solo parole bloccate
        'api_user'   => $user,
        'api_secret' => $secret,
    ]);

    $ch = curl_init('https://api.sightengine.com/1.0/text/check.json?' . $params);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10]);
    $r = json_decode(curl_exec($ch), true);
    curl_close($ch);

    // Con mode=ml la risposta contiene "moderation_classes" con un punteggio 0-1 per categoria
    if (!is_array($r) || !isset($r['moderation_classes'])) return true; // API non ha risposto → passa

    $classi = $r['moderation_classes'];
    $soglia = 0.5; // sopra 0.5 = contenuto problematico
    foreach (['sexual', 'discriminatory', 'insulting', 'violent', 'toxic', 'self-harm'] as $cat) {
        if (($classi[$cat] ?? 0) >= $soglia) return false;
    }
    return true;
}

/**
 * Controlla un'immagine (path temporaneo del file caricato).
 * Ritorna true se l'immagine è OK, false se contiene nudità/violenza/contenuti offensivi.
 * Se l'API non è configurata o non risponde → ritorna true (fail-open).
 */
function moderaImmagine(string $tmp): bool {
    $user   = getenv('SIGHTENGINE_USER');
    $secret = getenv('SIGHTENGINE_SECRET');
    if (!$user || !$secret) return true;

    $ch = curl_init('https://api.sightengine.com/1.0/check.json');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_POSTFIELDS     => [
            'media'      => new CURLFile($tmp, 'image/png'),
            'models'     => 'nudity,offensive,gore',
            'api_user'   => $user,
            'api_secret' => $secret,
        ],
    ]);
    $r = json_decode(curl_exec($ch), true);
    curl_close($ch);

    if (!is_array($r)) return true; // API non ha risposto → passa

    return ($r['nudity']['raw']     ?? 0) <= 0.6
        && ($r['nudity']['partial'] ?? 0) <= 0.6
        && ($r['offensive']['prob'] ?? 0) <= 0.6
        && ($r['gore']['prob']      ?? 0) <= 0.6;
}
?>
