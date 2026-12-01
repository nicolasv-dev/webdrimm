<?php
/* Builds and starts the DRIMM command of the Model page. */
require_once __DIR__ . '/lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: model.php');
    exit;
}
if (empty($_POST) && empty($_FILES)) {
    fail('The request is empty: the files are probably larger than the limit of the server.');
}

$errors = array();
$id = new_job();
$argv = array(bin_path('DRIMM'));
$use_model_file = has_upload('config_file');

$alpha = alphabet_arg($id, $errors);

if ($use_model_file) {
    /* Use 2: the model is given. */
    $cf = save_upload('config_file', $id, 'model.config', 'Model file', $errors);
    check_model_file($id, $cf, $errors);
    array_push($argv, '-cf', $cf);
} else {
    /* Use 1: the model is estimated. */
    $methods = array('Poly', 'PolyM', 'Softmax', 'SpM', 'SpH', 'Spl');
    $method = posted('method');
    if (!in_array($method, $methods, true)) $errors[] = 'Unknown drift.';
    $argv[] = "-$method";
    if ($method === 'SpM' || $method === 'SpH' || $method === 'Spl') {
        $n = int_param('segments', 'Number of segments', 1, WEBDRIMM_MAX_SEGMENTS, $errors);
        array_push($argv, '-N', (string) $n);
    }
    if ($method === 'SpH' || $method === 'Spl') {
        $nar = int_param('nar', 'Number of allers-retours', 1, WEBDRIMM_MAX_NAR, $errors);
        array_push($argv, '-Nar', (string) $nar);
    }
    $types = array('s', 'sm', 'ss');
    $type = posted('model_type');
    if (!in_array($type, $types, true)) $errors[] = 'Unknown kind of model.';
    $seq = save_upload('sequence_file', $id, 'sequences.fa', 'Sequence file', $errors);
    array_push($argv, "-$type", $seq);
    if ($method !== 'SpH' && $method !== 'Spl') {
        $deg = int_param('degree', 'Degree', 0, WEBDRIMM_MAX_DEGREE, $errors);
        array_push($argv, '-deg', (string) $deg);
    }
    $order = int_param('order', 'Order', 0, WEBDRIMM_MAX_ORDER, $errors);
    array_push($argv, '-order', (string) $order);
    if (posted('size') !== '') {
        if ($method === 'SpM' || $method === 'SpH' || $method === 'Spl') {
            $errors[] = 'The model size cannot be given with spline drifts.';
        } else {
            $size = int_param('size', 'Model size', 1, null, $errors);
            array_push($argv, '-n', (string) $size);
        }
    }
    foreach (array('L', 'AIC', 'BIC') as $opt) {
        if (checked($opt)) $argv[] = "-$opt";
    }
}
array_push($argv, '-a', $alpha, '-out', 'drimm');

/* Characteristics of the model. */
foreach (array('l' => 'Log-likelihood', 'aic' => 'AIC', 'bic' => 'BIC') as $opt => $label) {
    if (checked($opt)) {
        $f = save_upload("{$opt}_file", $id, "$opt.fa", "Sequence file for the $label", $errors);
        array_push($argv, "-$opt", $f);
    }
}
foreach (array('law', 'dist', 'pi') as $opt) {
    if (checked($opt)) $argv[] = "-$opt";
}
foreach (array('slaw' => 'stationary laws', 'sdist' => 'distributions') as $opt => $label) {
    if (checked($opt)) {
        $in = int_param("{$opt}_in", "First position ($label)", 0, null, $errors);
        $out = int_param("{$opt}_out", "Last position ($label)", 0, null, $errors);
        if ($in !== null && $out !== null && $in > $out) $errors[] = "Positions of the $label: first > last.";
        array_push($argv, "-$opt", (string) $in, (string) $out);
    }
}
$rel = array('R' => 'reliability', 'A' => 'availability', 'M' => 'maintainability',
             'lb' => 'BMP-failure rate', 'r' => 'RG-failure rate');
foreach ($rel as $opt => $label) {
    if (checked($opt)) {
        $ws = int_param("{$opt}_ws", "Number of working states ($label)", 1, null, $errors);
        $in = int_param("{$opt}_in", "First position ($label)", 0, null, $errors);
        $out = int_param("{$opt}_out", "Last position ($label)", 0, null, $errors);
        if ($in !== null && $out !== null && $in > $out) $errors[] = "Positions of the $label: first > last.";
        array_push($argv, "-$opt", (string) $ws, (string) $in, (string) $out);
    }
}
if (checked('simu')) {
    $nb = int_param('nbsimu', 'Number of simulated sequences', 1, WEBDRIMM_MAX_SIMU, $errors);
    array_push($argv, '-simu', (string) $nb);
}

if ($errors) {
    rrmdir(job_dir($id));
    fail($errors, 'model.php');
}
launch_job($id, array($argv));
