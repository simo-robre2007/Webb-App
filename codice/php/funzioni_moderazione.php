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
        'mode'       => 'ml,rules',  // ml = insulti/tossicità nel contesto; rules = liste armi/droga/ecc.
        'categories' => 'profanity,drug,weapon,extremism,medical',  // categorie per "rules"
        'api_user'   => $user,
        'api_secret' => $secret,
    ]);

    $ch = curl_init('https://api.sightengine.com/1.0/text/check.json?' . $params);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10]);
    $r = json_decode(curl_exec($ch), true);
    curl_close($ch);

    if (!is_array($r)) return true; // API non ha risposto → passa

    // 1) Controllo ml: "moderation_classes" con punteggio 0-1
    if (isset($r['moderation_classes'])) {
        $classi = $r['moderation_classes'];
        $soglia = 0.5;
        foreach (['sexual', 'discriminatory', 'insulting', 'violent', 'toxic', 'self-harm'] as $cat) {
            if (($classi[$cat] ?? 0) >= $soglia) return false;
        }
    }

    // 2) Controllo rules: se ci sono "matches" in una categoria → bloccato
    foreach (['profanity', 'drug', 'weapon', 'extremism', 'medical'] as $cat) {
        if (!empty($r[$cat]['matches'])) return false;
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
            // rilevo il tipo reale dell'immagine invece di forzare image/png
            'media'      => new CURLFile($tmp, mime_content_type($tmp) ?: 'image/jpeg'),
            'models'     => 'nudity,offensive,gore,weapon',  // aggiunto rilevamento armi
            'api_user'   => $user,
            'api_secret' => $secret,
        ],
    ]);
    $r = json_decode(curl_exec($ch), true);
    curl_close($ch);

    if (!is_array($r)) return true; // API non ha risposto → passa

    // Il modello "weapon" può ritornare un numero diretto oppure classi (firearm, knife...)
    $weapon_score = 0;
    if (isset($r['weapon'])) {
        if (is_numeric($r['weapon'])) {
            $weapon_score = (float)$r['weapon'];
        } elseif (isset($r['weapon']['classes']) && is_array($r['weapon']['classes'])) {
            $weapon_score = max($r['weapon']['classes']); // prendo la classe col punteggio più alto
        }
    }

    return ($r['nudity']['raw']     ?? 0) <= 0.6
        && ($r['nudity']['partial'] ?? 0) <= 0.6
        && ($r['offensive']['prob'] ?? 0) <= 0.6
        && ($r['gore']['prob']      ?? 0) <= 0.6
        && $weapon_score            <= 0.6;
}
?>
