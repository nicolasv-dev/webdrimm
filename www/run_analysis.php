<?php
/* Builds and starts the commands PVALUEdmm, PROBAword and PROBAlength of the Analysis page. */
require_once __DIR__ . '/lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: analysis.php');
    exit;
}
if (empty($_POST) && empty($_FILES)) {
    fail('The request is empty: the files are probably larger than the limit of the server.', 'analysis.php');
}

$errors = array();
$id = new_job();
$alpha = alphabet_arg($id, $errors);
$cf = save_upload('config_file', $id, 'model.config', 'Model file', $errors);
check_model_file($id, $cf, $errors);
$commands = array();

if (checked('pvalue')) {
    $w = word_param('word', 'Word (p-value)', $errors);
    $c = int_param('occurrences', 'Number of occurrences', 0, null, $errors);
    $commands[] = array(bin_path('PVALUEdmm'), '-w', $w, '-c', (string) $c, '-a', $alpha, '-cf', $cf);
}
if (checked('wp')) {
    $w = word_param('word2', 'Word (probabilities)', $errors);
    $in = int_param('in', 'First position (word probabilities)', 0, null, $errors);
    $out = int_param('out', 'Last position (word probabilities)', 0, null, $errors);
    if ($in !== null && $out !== null && $in > $out) $errors[] = 'Word probabilities: first position > last position.';
    $commands[] = array(bin_path('PROBAword'), '-w', $w, '-pos', (string) $in, (string) $out,
                        '-a', $alpha, '-cf', $cf);
}
if (checked('kmer')) {
    $k = int_param('length', 'k (k-mer probabilities)', 1, 30, $errors);
    $in = int_param('in2', 'First position (k-mer probabilities)', 0, null, $errors);
    $out = int_param('out2', 'Last position (k-mer probabilities)', 0, null, $errors);
    if ($in !== null && $out !== null && $in > $out) $errors[] = 'K-mer probabilities: first position > last position.';
    $seq = save_upload('sequence_file', $id, 'sequences.fa', 'Sequence file (k-mer probabilities)', $errors);
    $commands[] = array(bin_path('PROBAlength'), '-w', (string) $k, '-a', $alpha, '-s', $seq,
                        '-pos', (string) $in, (string) $out, '-out', 'kmer', '-cf', $cf);
}
if (!$commands) $errors[] = 'Choose at least one analysis.';

if ($errors) {
    rrmdir(job_dir($id));
    fail($errors, 'analysis.php');
}
launch_job($id, $commands);
