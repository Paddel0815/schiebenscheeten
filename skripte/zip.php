<?php
$xml = simplexml_load_file('..\erweiterungen\com_schiebenscheeten\schiebenscheeten.xml');
$version = (string)$xml->version;

$distDir = '../dist';
if (!is_dir($distDir)) {
    mkdir($distDir, 0777, true);
}

$zipPath = $distDir . '/com_schiebenscheeten_' . $version . '.zip';

$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    die("Cannot open zip\n");
}
$dir = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('..\erweiterungen\com_schiebenscheeten'));
foreach ($dir as $file) {
    if (!$file->isDir()) {
        $local = str_replace('\\', '/', substr($file->getPathname(), 2));
        if ($local === 'zip.php' || $local === 'zip.py') continue;
        $zip->addFile($file->getPathname(), $local);
    }
}
$zip->close();
echo "ZIP created successfully at $zipPath\n";
