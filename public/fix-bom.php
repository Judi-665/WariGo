<?php
$fichiers = ['manifest.json', 'sw.js'];

foreach ($fichiers as $f) {
    $contenu = file_get_contents($f);
    // Supprime le BOM UTF-8 (EF BB BF) s'il est présent
    $bom = pack('H*','EFBBBF');
    $contenu = preg_replace("/^$bom/", '', $contenu);
    file_put_contents($f, $contenu);
    echo "$f nettoyé<br>";
}
?>