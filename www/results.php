<?php
/* Waiting page, then results of a job. */
require_once __DIR__ . '/lib.php';

$id = isset($_GET['id']) ? (string) $_GET['id'] : '';
if (!valid_job_id($id) || !is_dir(job_dir($id))) {
    fail('Unknown job (results are kept ' . WEBDRIMM_KEEP_DAYS . ' days).');
}
$dir = job_dir($id);
$running = file_exists("$dir/.lock");

if ($running) {
    header('Refresh: 5');
}
page_header('WebDRIMM - Results', '');
$url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' .
       $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

echo "<fieldset class=\"allvar box\"><legend>Job " . h($id) . "</legend>\n";
echo "<p>Commands run on the server (DRIMM " . h(drimm_version()) . "; the same commands can be run on your computer):</p>\n";
echo "<pre class=\"cmd\">" . h(file_get_contents("$dir/.commands")) . "</pre>\n";

if ($running) {
    echo "<p><b>Running&hellip;</b> This page is reloaded every 5 seconds. You can also bookmark it and come back later:<br />\n";
    echo "<a href=\"" . h($url) . "\">" . h($url) . "</a></p>\n";
    echo "<p>The results are kept " . WEBDRIMM_KEEP_DAYS . " days.</p>\n</fieldset>\n";
    page_footer();
    exit;
}

$status = file_exists("$dir/.status") ? array_map('intval', file("$dir/.status", FILE_IGNORE_NEW_LINES)) : array();
foreach ($status as $s) {
    if ($s === 124) echo "<p class=\"error\">A program was stopped after " . WEBDRIMM_TIMEOUT . " seconds: reduce the size of the problem, or install DRIMM on your computer (see <a href=\"download.php\">Download</a>).</p>\n";
    elseif ($s !== 0) echo "<p class=\"error\">A program ended with an error (code $s); see the messages below.</p>\n";
}

/* Output files. */
$files = job_output_files($id);
$base = WEBDRIMM_OUTPUTS_URL . '/' . $id;
echo "<p><a class=\"button\" href=\"download_all.php?id=" . h($id) . "\">Download all the files</a> " .
     "<small>(results, messages, command lines and input files, in one archive)</small></p>\n";
if ($files) {
    echo "<p>Output files (right-click to save):</p>\n<ul>\n";
    foreach ($files as $f) {
        echo "<li><a href=\"" . h("$base/" . rawurlencode($f)) . "\">" . h($f) . "</a> (" .
             number_format(filesize("$dir/$f")) . " bytes)</li>\n";
    }
    echo "</ul>\n";
}

/* Standard output; the lines of PVALUEdmm are shown in a table. */
$out = file_exists("$dir/stdout.txt") ? file("$dir/stdout.txt", FILE_IGNORE_NEW_LINES) : array();
$pv = array();
$other = array();
foreach ($out as $line) {
    $t = preg_split('/\s+/', trim($line));
    if (count($t) === 5 && preg_match('/^[A-Za-z0-9]+$/', $t[0]) && is_numeric($t[1]) &&
        is_numeric($t[2]) && is_numeric($t[3]) && is_numeric($t[4])) {
        $pv[] = $t;
    } else {
        $other[] = $line;
    }
}
if ($pv) {
    echo "<p>P-value of the number of occurrences:</p>\n<table class=\"results\">\n";
    echo "<tr><th>Word</th><th>N<sub>obs</sub></th><th>E(N)</th><th>Tail</th><th>log<sub>10</sub></th><th>P-value</th></tr>\n";
    foreach ($pv as $t) {
        $over = (float) $t[1] >= (float) $t[2];
        echo "<tr><td>" . h($t[0]) . "</td><td>" . h($t[1]) . "</td><td>" . h($t[2]) . "</td><td>" .
             ($over ? "P(N &ge; N<sub>obs</sub>)" : "P(N &le; N<sub>obs</sub>)") . "</td><td>" .
             h($t[3]) . "</td><td>" . h($t[4]) . "</td></tr>\n";
    }
    echo "</table>\n<p><small>The word is over-represented when N<sub>obs</sub> &ge; E(N) (the upper tail is given), under-represented otherwise (lower tail).</small></p>\n";
}
if ($other) {
    $n = count($other);
    $shown = array_slice($other, 0, 300);
    echo "<p>Messages of the programs" . ($n > 300 ? " (first 300 lines of $n)" : "") . ":</p>\n";
    echo "<pre class=\"out\">" . h(implode("\n", $shown)) . "</pre>\n";
}
$err = file_exists("$dir/stderr.txt") ? trim(file_get_contents("$dir/stderr.txt")) : '';
if ($err !== '') {
    echo "<p>Error messages:</p>\n<pre class=\"out error\">" . h(substr($err, 0, 20000)) . "</pre>\n";
}
echo "<p><a href=\"model.php\">New model</a> | <a href=\"analysis.php\">New analysis</a></p>\n";
echo "</fieldset>\n";
page_footer();
