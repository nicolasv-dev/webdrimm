<?php
/*
 * All the files of a finished job in one archive: the output files, the
 * messages of the programs, the command lines, and the input files (sequences,
 * model, alphabet), so that the commands can be run again in the extracted
 * directory. A .zip archive when the PHP extension zip is available, a .tar.gz
 * archive otherwise.
 */
require_once __DIR__ . '/lib.php';

$id = isset($_GET['id']) ? (string) $_GET['id'] : '';
if (!valid_job_id($id) || !is_dir(job_dir($id))) {
    fail('Unknown job (results are kept ' . WEBDRIMM_KEEP_DAYS . ' days).');
}
$dir = job_dir($id);
if (file_exists("$dir/.lock")) {
    fail('The job is still running.', 'results.php?id=' . $id);
}

/* Name in the archive => file on the server. */
$entries = array();
foreach (job_output_files($id) as $f) $entries[$f] = "$dir/$f";
foreach (array('stdout.txt', 'stderr.txt') as $f) {
    if (is_file("$dir/$f") && filesize("$dir/$f") > 0) $entries[$f] = "$dir/$f";
}
$entries['commands.txt'] = "$dir/.commands";
foreach (glob("$dir/files/*") as $f) $entries['files/' . basename($f)] = $f;
if (is_file("$dir/.inputs")) {
    foreach (file("$dir/.inputs", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $f) {
        if (is_file($f)) $entries[basename($f)] = $f;
    }
}

$name = "webdrimm_$id";
$tmp = tempnam(sys_get_temp_dir(), 'webdrimm');
unlink($tmp);

if (class_exists('ZipArchive')) {
    $archive = "$tmp.zip";
    $zip = new ZipArchive();
    if ($zip->open($archive, ZipArchive::CREATE) !== true) fail('The archive could not be created.');
    foreach ($entries as $in => $path) $zip->addFile($path, "$name/$in");
    $zip->close();
    $type = 'application/zip';
    $ext = 'zip';
} else {
    $tar = "$tmp.tar";
    $phar = new PharData($tar);
    foreach ($entries as $in => $path) $phar->addFile($path, "$name/$in");
    $phar->compress(Phar::GZ);
    unset($phar);
    unlink($tar);
    $archive = "$tmp.tar.gz";
    $type = 'application/gzip';
    $ext = 'tar.gz';
}

header("Content-Type: $type");
header("Content-Disposition: attachment; filename=\"$name.$ext\"");
header('Content-Length: ' . filesize($archive));
readfile($archive);
unlink($archive);
