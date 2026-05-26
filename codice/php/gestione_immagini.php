<?php
$dir_base = __DIR__ . "/img/prodotti/";

if (isset($_GET['delete'])) {
    $file = $_GET['delete'];

    // sicurezza: evita path esterni
    $realPath = realpath($file);

    if ($realPath && strpos($realPath, realpath($dir_base)) === 0) {
        unlink($realPath);
        echo "<p style='color:red;'>Immagine eliminata.</p>";
    }
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($dir_base)
);

echo "<h2>Lista immagini prodotti</h2>";

foreach ($iterator as $file) {

    if ($file->isFile()) {

        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif'])) {

            $path = str_replace(__DIR__, '', $file->getPathname());

            echo "<div style='margin-bottom:20px;border:1px solid #ccc;padding:10px;'>";

            echo "<img src='{$path}' style='max-width:200px;display:block;margin-bottom:10px;'>";

            echo "<p>{$path}</p>";

            echo "<a href='?delete=" . urlencode($file->getPathname()) . "' 
                     onclick='return confirm(\"Eliminare immagine?\")'>
                     <button>Elimina</button>
                  </a>";

            echo "</div>";
        }
    }
}
?>