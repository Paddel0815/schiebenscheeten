<?php
$zip = new ZipArchive();
if ($zip->open('..\com_schiebenscheeten_0.5.0.zip', ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    die("Cannot open zip\n");
}
$dir = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('.'));
foreach ($dir as $file) {
    if (!$file->isDir()) {
        $local = str_replace('\\', '/', substr($file->getPathname(), 2));
        if ($local === 'zip.php') continue;
        $zip->addFile($file->getPathname(), $local);
    }
}
$zip->close();
echo "ZIP created successfully.\n";
