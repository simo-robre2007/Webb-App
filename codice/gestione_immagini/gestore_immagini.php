<?php
// ─── Configurazione ────────────────────────────────────────────────
define('BASE_IMG',     '/app/codice/img');
define('DIR_UTENTI',   BASE_IMG . '/utenti');
define('DIR_PRODOTTI', BASE_IMG . '/prodotti');

// ─── Crea cartelle base se non esistono ────────────────────────────
foreach ([BASE_IMG, DIR_UTENTI, DIR_PRODOTTI] as $dir) {
    if (!is_dir($dir)) mkdir($dir, 0775, true);
}

// ─── Helpers ───────────────────────────────────────────────────────
function ext(array $file): string {
    return strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
}
function allowed(string $e): bool {
    return in_array($e, ['jpg','jpeg','png','webp','gif']);
}
$msgs = [];

// ─── Upload immagine utente ────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'utente') {
    $id = trim($_POST['id_utente'] ?? '');
    $file = $_FILES['img_utente'] ?? null;
    if (!$id || !is_numeric($id)) {
        $msgs[] = ['type'=>'error', 'text'=>'ID utente non valido.'];
    } elseif (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        $msgs[] = ['type'=>'error', 'text'=>'Nessun file caricato o errore upload.'];
    } else {
        $e = ext($file);
        if (!allowed($e)) {
            $msgs[] = ['type'=>'error', 'text'=>'Formato non supportato. Usa jpg, png, webp o gif.'];
        } else {
            // Rimuovi vecchie immagini dello stesso utente
            foreach (glob(DIR_UTENTI . '/' . $id . '.*') as $old) unlink($old);
            $dest = DIR_UTENTI . '/' . $id . '.' . $e;
            if (move_uploaded_file($file['tmp_name'], $dest)) {
                $msgs[] = ['type'=>'ok', 'text'=>"✓ Immagine utente #$id salvata."];
            } else {
                $msgs[] = ['type'=>'error', 'text'=>'Errore nel salvataggio del file.'];
            }
        }
    }
}

// ─── Upload immagini prodotto ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'prodotto') {
    $id = trim($_POST['id_prodotto'] ?? '');
    if (!$id || !is_numeric($id)) {
        $msgs[] = ['type'=>'error', 'text'=>'ID prodotto non valido.'];
    } else {
        $dir = DIR_PRODOTTI . '/' . $id;
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $salvate = 0;
        for ($i = 1; $i <= 3; $i++) {
            $key = 'img_prodotto_' . $i;
            $file = $_FILES[$key] ?? null;
            if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) continue;
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $msgs[] = ['type'=>'error', 'text'=>"Errore upload immagine $i."];
                continue;
            }
            $e = ext($file);
            if (!allowed($e)) {
                $msgs[] = ['type'=>'error', 'text'=>"Immagine $i: formato non supportato."];
                continue;
            }
            foreach (glob($dir . '/' . $i . '.*') as $old) unlink($old);
            $dest = $dir . '/' . $i . '.' . $e;
            if (move_uploaded_file($file['tmp_name'], $dest)) $salvate++;
            else $msgs[] = ['type'=>'error', 'text'=>"Errore salvataggio immagine $i."];
        }
        if ($salvate > 0)
            $msgs[] = ['type'=>'ok', 'text'=>"✓ $salvate immagine/i prodotto #$id salvate."];
        elseif (empty($msgs))
            $msgs[] = ['type'=>'warn', 'text'=>'Nessuna immagine selezionata.'];
    }
}

// ─── Leggi struttura cartelle ──────────────────────────────────────
function leggiStruttura(): array {
    $out = ['utenti'=>[], 'prodotti'=>[]];

    // Utenti
    foreach (glob(DIR_UTENTI . '/*.*') as $f) {
        $out['utenti'][] = [
            'name' => basename($f),
            'size' => round(filesize($f)/1024, 1),
            'path' => '/img/utenti/' . basename($f),
        ];
    }

    // Prodotti
    foreach (glob(DIR_PRODOTTI . '/*', GLOB_ONLYDIR) as $d) {
        $pid = basename($d);
        $imgs = [];
        foreach (glob($d . '/*.*') as $f) {
            $imgs[] = [
                'name' => basename($f),
                'size' => round(filesize($f)/1024, 1),
                'path' => '/img/prodotti/' . $pid . '/' . basename($f),
            ];
        }
        $out['prodotti'][$pid] = $imgs;
    }

    return $out;
}

$struttura = leggiStruttura();
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestore Immagini</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --bg:      #0d0d0f;
    --bg2:     #14141a;
    --bg3:     #1c1c26;
    --border:  #2a2a38;
    --accent:  #7c6af7;
    --accent2: #f7916a;
    --ok:      #4ade80;
    --err:     #f87171;
    --warn:    #facc15;
    --text:    #e8e8f0;
    --muted:   #6b6b88;
    --radius:  14px;
}

body {
    font-family: 'DM Mono', monospace;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    padding: 2rem 1rem;
}

/* ── Header ── */
header {
    text-align: center;
    margin-bottom: 3rem;
}
header h1 {
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: clamp(2rem, 5vw, 3.5rem);
    letter-spacing: -1px;
    background: linear-gradient(135deg, var(--accent) 0%, var(--accent2) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1.1;
}
header p {
    color: var(--muted);
    font-size: .85rem;
    margin-top: .5rem;
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* ── Layout ── */
.container { max-width: 1100px; margin: 0 auto; }

.grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}
@media(max-width:700px){ .grid-2 { grid-template-columns: 1fr; } }

/* ── Panels ── */
.panel {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    transition: border-color .2s;
}
.panel:hover { border-color: var(--accent); }

.panel-head {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--border);
    background: var(--bg3);
}
.panel-icon {
    width: 36px; height: 36px;
    border-radius: 8px;
    display: grid; place-items: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}
.panel-icon.u { background: rgba(124,106,247,.18); }
.panel-icon.p { background: rgba(247,145,106,.18); }

.panel-head h2 {
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: 1rem;
    letter-spacing: .5px;
}
.panel-body { padding: 1.5rem; }

/* ── Form elements ── */
label {
    display: block;
    font-size: .72rem;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: var(--muted);
    margin-bottom: .4rem;
    margin-top: 1rem;
}
label:first-child { margin-top: 0; }

input[type="text"], input[type="number"] {
    width: 100%;
    background: var(--bg3);
    border: 1px solid var(--border);
    border-radius: 8px;
    color: var(--text);
    font-family: 'DM Mono', monospace;
    font-size: .9rem;
    padding: .65rem 1rem;
    outline: none;
    transition: border-color .2s;
}
input[type="text"]:focus, input[type="number"]:focus {
    border-color: var(--accent);
}

/* ── File drop zones ── */
.upload-row {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: .75rem;
    margin-top: .4rem;
}
.upload-row.single { grid-template-columns: 1fr; }

.drop-zone {
    position: relative;
    border: 1.5px dashed var(--border);
    border-radius: 10px;
    padding: 1rem .5rem;
    text-align: center;
    cursor: pointer;
    transition: border-color .2s, background .2s;
    min-height: 90px;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    gap: .3rem;
}
.drop-zone:hover, .drop-zone.has-file {
    border-color: var(--accent);
    background: rgba(124,106,247,.06);
}
.drop-zone input[type="file"] {
    position: absolute; inset: 0;
    opacity: 0; cursor: pointer; width: 100%; height: 100%;
}
.drop-icon { font-size: 1.5rem; }
.drop-label {
    font-size: .68rem;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 1px;
}
.drop-filename {
    font-size: .7rem;
    color: var(--ok);
    word-break: break-all;
    padding: 0 .25rem;
}

/* ── Buttons ── */
.btn {
    display: inline-flex; align-items: center; gap: .5rem;
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: .85rem;
    letter-spacing: .5px;
    padding: .75rem 1.5rem;
    border: none; border-radius: 8px;
    cursor: pointer;
    transition: transform .15s, opacity .15s;
    margin-top: 1.25rem;
    width: 100%;
    justify-content: center;
}
.btn:hover { transform: translateY(-1px); opacity: .9; }
.btn:active { transform: translateY(0); }
.btn-utente  { background: var(--accent);  color: #fff; }
.btn-prodotto{ background: var(--accent2); color: #fff; }
.btn-explorer{ background: var(--bg3); color: var(--text); border: 1px solid var(--border); }
.btn-explorer:hover { border-color: var(--accent); }

/* ── Messaggi ── */
.msg-list { margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: .5rem; }
.msg {
    padding: .75rem 1rem;
    border-radius: 8px;
    font-size: .82rem;
    display: flex; align-items: center; gap: .5rem;
    animation: slideIn .3s ease;
}
@keyframes slideIn { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:none; } }
.msg.ok   { background: rgba(74,222,128,.1);  color: var(--ok);  border: 1px solid rgba(74,222,128,.25); }
.msg.error{ background: rgba(248,113,113,.1); color: var(--err); border: 1px solid rgba(248,113,113,.25); }
.msg.warn { background: rgba(250,204,21,.1);  color: var(--warn);border: 1px solid rgba(250,204,21,.25); }

/* ── Explorer ── */
.explorer {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
}
.explorer-head {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--border);
    background: var(--bg3);
}
.explorer-head h2 {
    font-family: 'Syne', sans-serif;
    font-weight: 700;
}
.badge {
    font-size: .7rem;
    padding: .2rem .6rem;
    border-radius: 99px;
    background: rgba(124,106,247,.15);
    color: var(--accent);
    font-family: 'DM Mono', monospace;
}

.tree { padding: 1.5rem; font-size: .82rem; line-height: 1.8; }

.tree-dir {
    display: flex; align-items: center; gap: .5rem;
    color: var(--accent);
    font-family: 'Syne', sans-serif;
    font-weight: 600;
    margin-top: .75rem;
    font-size: .85rem;
}
.tree-dir:first-child { margin-top: 0; }

.tree-sub {
    display: flex; align-items: center; gap: .5rem;
    color: var(--accent2);
    font-family: 'Syne', sans-serif;
    font-weight: 600;
    margin-top: .5rem;
    padding-left: 1.5rem;
    font-size: .82rem;
}

.tree-file {
    display: flex; align-items: center; justify-content: space-between;
    padding: .3rem .6rem;
    margin: .15rem 0;
    border-radius: 6px;
    transition: background .15s;
}
.tree-file:hover { background: var(--bg3); }
.tree-file-l { display: flex; align-items: center; gap: .5rem; color: var(--text); }
.tree-file-size {
    font-size: .7rem;
    color: var(--muted);
    white-space: nowrap;
}

.tree-indent  { padding-left: 1.5rem; }
.tree-indent2 { padding-left: 3rem; }

.empty-tree {
    text-align: center;
    padding: 2rem;
    color: var(--muted);
    font-size: .82rem;
}
.empty-tree .big { font-size: 2rem; margin-bottom: .5rem; }

.sep { color: var(--border); user-select: none; }
.tag-dir  { font-size: .65rem; padding: .1rem .4rem; border-radius: 4px; background: rgba(124,106,247,.12); color: var(--accent); }
.tag-file { font-size: .65rem; padding: .1rem .4rem; border-radius: 4px; background: rgba(247,145,106,.12); color: var(--accent2); }

footer {
    text-align: center;
    margin-top: 3rem;
    color: var(--muted);
    font-size: .72rem;
    letter-spacing: 1px;
}
</style>
</head>
<body>

<div class="container">

    <header>
        <h1>Gestore Immagini</h1>
        <p>Upload · Organizza · Esplora</p>
    </header>

    <?php if ($msgs): ?>
    <div class="msg-list">
        <?php foreach ($msgs as $m): ?>
            <div class="msg <?= $m['type'] ?>">
                <?= $m['type']==='ok' ? '✓' : ($m['type']==='error' ? '✕' : '⚠') ?>
                <?= htmlspecialchars($m['text']) ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="grid-2">

        <!-- ── Utente ── -->
        <div class="panel">
            <div class="panel-head">
                <div class="panel-icon u">👤</div>
                <div>
                    <h2>Immagine Utente</h2>
                </div>
            </div>
            <div class="panel-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="utente">
                    <label>ID Utente</label>
                    <input type="number" name="id_utente" placeholder="es. 42" min="1" required>

                    <label>Immagine profilo</label>
                    <div class="upload-row single">
                        <div class="drop-zone" id="dz-u">
                            <input type="file" name="img_utente" accept="image/*"
                                   onchange="previewDrop(this,'dz-u')">
                            <div class="drop-icon">🖼️</div>
                            <div class="drop-label">Clicca o trascina</div>
                            <div class="drop-filename" id="dz-u-name"></div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-utente">
                        ↑ Carica immagine utente
                    </button>
                </form>
            </div>
        </div>

        <!-- ── Prodotto ── -->
        <div class="panel">
            <div class="panel-head">
                <div class="panel-icon p">📦</div>
                <div>
                    <h2>Immagini Prodotto</h2>
                </div>
            </div>
            <div class="panel-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="prodotto">
                    <label>ID Prodotto</label>
                    <input type="number" name="id_prodotto" placeholder="es. 101" min="1" required>

                    <label>Immagini (max 3)</label>
                    <div class="upload-row">
                        <?php for($i=1;$i<=3;$i++): ?>
                        <div class="drop-zone" id="dz-p<?=$i?>">
                            <input type="file" name="img_prodotto_<?=$i?>" accept="image/*"
                                   onchange="previewDrop(this,'dz-p<?=$i?>')">
                            <div class="drop-icon"><?= $i===1?'🥇':($i===2?'🥈':'🥉') ?></div>
                            <div class="drop-label">Img <?=$i?></div>
                            <div class="drop-filename" id="dz-p<?=$i?>-name"></div>
                        </div>
                        <?php endfor; ?>
                    </div>

                    <button type="submit" class="btn btn-prodotto">
                        ↑ Carica immagini prodotto
                    </button>
                </form>
            </div>
        </div>

    </div>

    <!-- ── Explorer ── -->
    <div class="explorer">
        <div class="explorer-head">
            <h2>📁 Struttura File</h2>
            <form method="GET" style="margin:0">
                <button type="submit" class="btn btn-explorer" style="margin:0;width:auto;padding:.5rem 1rem">
                    ↻ Aggiorna
                </button>
            </form>
        </div>
        <div class="tree">

            <?php
            $totU = count($struttura['utenti']);
            $totP = count($struttura['prodotti']);
            $totFile = $totU;
            foreach($struttura['prodotti'] as $imgs) $totFile += count($imgs);
            ?>

            <?php if ($totFile === 0): ?>
                <div class="empty-tree">
                    <div class="big">🗂️</div>
                    Nessun file ancora. Carica qualcosa!
                </div>
            <?php else: ?>

            <!-- ROOT -->
            <div class="tree-dir">
                <span class="sep">┌─</span> 📂 /app/codice/img/
                <span class="badge"><?= $totFile ?> file</span>
            </div>

            <!-- UTENTI -->
            <div class="tree-indent">
                <div class="tree-dir">
                    <span class="sep">├─</span> 📂 utenti/
                    <span class="badge"><?= $totU ?></span>
                </div>
                <div class="tree-indent">
                    <?php if (!$struttura['utenti']): ?>
                        <div style="color:var(--muted);font-size:.75rem;padding:.25rem .6rem;">vuota</div>
                    <?php endif; ?>
                    <?php foreach ($struttura['utenti'] as $idx => $f): ?>
                        <?php $last = $idx === array_key_last($struttura['utenti']) && !$struttura['prodotti']; ?>
                        <div class="tree-file">
                            <div class="tree-file-l">
                                <span class="sep"><?= $last?'└─':'├─' ?></span>
                                🖼️ <?= htmlspecialchars($f['name']) ?>
                                <span class="tag-file">utente</span>
                            </div>
                            <span class="tree-file-size"><?= $f['size'] ?> KB</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- PRODOTTI -->
            <?php if ($struttura['prodotti']): ?>
            <div class="tree-indent">
                <div class="tree-dir">
                    <span class="sep">└─</span> 📂 prodotti/
                    <span class="badge"><?= count($struttura['prodotti']) ?> cartelle</span>
                </div>
                <div class="tree-indent">
                    <?php $pids = array_keys($struttura['prodotti']); ?>
                    <?php foreach ($pids as $pi => $pid): ?>
                        <?php $lastDir = $pi === array_key_last($pids); ?>
                        <div class="tree-sub">
                            <span class="sep"><?= $lastDir?'└─':'├─' ?></span>
                            📦 <?= htmlspecialchars($pid) ?>/
                            <span class="tag-dir">prodotto</span>
                        </div>
                        <div class="tree-indent2">
                            <?php $imgs = $struttura['prodotti'][$pid]; ?>
                            <?php foreach ($imgs as $fi => $f): ?>
                                <div class="tree-file">
                                    <div class="tree-file-l">
                                        <span class="sep"><?= $fi===array_key_last($imgs)?'└─':'├─' ?></span>
                                        🖼️ <?= htmlspecialchars($f['name']) ?>
                                    </div>
                                    <span class="tree-file-size"><?= $f['size'] ?> KB</span>
                                </div>
                            <?php endforeach; ?>
                            <?php if (!$imgs): ?>
                                <div style="color:var(--muted);font-size:.75rem;padding:.25rem .6rem;">vuota</div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php endif; ?>
        </div>
    </div>

    <footer>gestore_immagini.php &nbsp;·&nbsp; /app/codice/img</footer>

</div>

<script>
function previewDrop(input, zoneId) {
    const zone = document.getElementById(zoneId);
    const nameEl = document.getElementById(zoneId + '-name');
    if (input.files && input.files[0]) {
        zone.classList.add('has-file');
        nameEl.textContent = input.files[0].name;
    } else {
        zone.classList.remove('has-file');
        nameEl.textContent = '';
    }
}
</script>
</body>
</html>
