<?php
/*
 * WebDRIMM: common functions (page layout, form checks, jobs).
 *
 * Every value sent by the browser is checked (integers, words, file sizes) and
 * every argument of a command line is quoted with escapeshellarg(); uploaded
 * files are stored under fixed names in the directory of the job.
 */

require_once __DIR__ . '/config.php';

/* ------------------------------------------------------------------ layout */

function h($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function page_header($title, $active = '') {
    $tabs = array('model' => array('model.php', 'Model'),
                  'analysis' => array('analysis.php', 'Analysis'),
                  'help' => array('help.php', 'Help'),
                  'download' => array('download.php', 'Download'));
    echo "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n";
    echo "<meta charset=\"UTF-8\" />\n";
    echo "<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />\n";
    echo "<link rel=\"stylesheet\" type=\"text/css\" href=\"css/style.css\" />\n";
    echo "<link rel=\"stylesheet\" type=\"text/css\" href=\"css/style_blue.css\" />\n";
    echo "<link rel=\"stylesheet\" type=\"text/css\" href=\"css/webdrimm.css\" />\n";
    echo "<script src=\"js/form_check.js\"></script>\n";
    echo "<title>" . h($title) . "</title>\n</head>\n<body>\n";
    echo "<div id=\"page\"><div id=\"page-bis\"><div id=\"content\">\n";
    echo "<ul id=\"log_frame\"><li></li></ul>\n";
    echo "<div id=\"header\"><span id=\"logo\"><a href=\"index.php\">D<span class=\"logo_color\">R</span>IM<span class=\"logo_color\">M</span></a></span></div>\n";
    echo "<ul id=\"menu\">\n";
    foreach ($tabs as $key => $tab) {
        $cls = ($key === $active) ? " class=\"red\"" : "";
        echo "  <li><a$cls href=\"" . $tab[0] . "\">" . $tab[1] . "</a></li>\n";
    }
    echo "</ul>\n<br /><br /><br /><br />\n";
}

/* Version of the installed DRIMM, read in the help of the program ("DRIMM v2.8.1"). */
function drimm_version() {
    static $v = null;
    if ($v === null) {
        $v = '?';
        $p = WEBDRIMM_BIN . '/DRIMM';
        if (is_executable($p)) {
            $out = array();
            exec(escapeshellarg($p) . ' -h 2>&1', $out);
            foreach ($out as $line) {
                if (preg_match('/DRIMM v([0-9][0-9A-Za-z.\-]*)/', $line, $m)) { $v = $m[1]; break; }
            }
        }
    }
    return $v;
}

function page_footer() {
    echo "</div>\n"; /* content */
    echo "<div id=\"footer\">WebDRIMM " . WEBDRIMM_VERSION .
         " &ndash; DRIMM " . h(drimm_version()) . " &ndash; Universit&eacute; de Rouen Normandie | " .
         "<a href=\"download.php#license\">License</a> | " .
         "<a href=\"download.php#contact\">Contact</a></div>\n";
    echo "</div></div>\n</body>\n</html>\n";
}

/* Help icon opening a small window. */
function help_icon($page, $name) {
    return "<a href=\"" . h($page) . "\" onclick=\"return popup(this.href, '" . h($name) . "');\">" .
           "<img class=\"help\" src=\"images/help.gif\" alt=\"help\" /></a>";
}

/* Stops the request with an error page. */
function fail($messages, $back = 'model.php') {
    if (!is_array($messages)) $messages = array($messages);
    page_header('WebDRIMM error');
    echo "<fieldset class=\"allvar box\"><legend>Error</legend>\n<ul>\n";
    foreach ($messages as $m) echo "<li>" . h($m) . "</li>\n";
    echo "</ul>\n<p><a href=\"" . h($back) . "\">Back to the form</a></p>\n</fieldset>\n";
    page_footer();
    exit;
}

/* ------------------------------------------------------------ form values */

function posted($name) {
    return isset($_POST[$name]) ? trim((string) $_POST[$name]) : '';
}

function checked($name) {
    return isset($_POST[$name]) && $_POST[$name] !== '';
}

/* Integer of the form, between $min and $max; adds a message to $errors otherwise. */
function int_param($name, $label, $min, $max, &$errors) {
    $v = posted($name);
    if ($v === '' || !preg_match('/^[0-9]+$/', $v)) {
        $errors[] = "$label must be a non-negative integer.";
        return null;
    }
    $i = (int) $v;
    if ($i < $min || ($max !== null && $i > $max)) {
        $errors[] = "$label must be between $min and " . ($max === null ? 'infinity' : $max) . ".";
        return null;
    }
    return $i;
}

/* A word written with letters (DNA, RNA, proteins or a user alphabet of letters/digits). */
function word_param($name, $label, &$errors) {
    $w = posted($name);
    if (!preg_match('/^[A-Za-z0-9]{1,30}$/', $w)) {
        $errors[] = "$label must be made of 1 to 30 letters.";
        return null;
    }
    return $w;
}

/* ------------------------------------------------------------------- jobs */

function bin_path($program) {
    $p = WEBDRIMM_BIN . '/' . $program;
    if (!is_file($p) || !is_executable($p)) {
        fail("The program $program is not installed on this server (" . WEBDRIMM_BIN . "). " .
             "See the installation instructions in README.md.");
    }
    return $p;
}

function valid_job_id($id) {
    return is_string($id) && preg_match('/^[0-9a-f]{16}$/', $id);
}

function job_dir($id) {
    return WEBDRIMM_OUTPUTS . '/' . $id;
}

/* Deletes the jobs older than WEBDRIMM_KEEP_DAYS days. */
function cleanup_jobs() {
    if (WEBDRIMM_KEEP_DAYS <= 0) return;
    $limit = time() - WEBDRIMM_KEEP_DAYS * 86400;
    foreach (glob(WEBDRIMM_OUTPUTS . '/*', GLOB_ONLYDIR) as $d) {
        if (valid_job_id(basename($d)) && filemtime($d) < $limit) {
            rrmdir($d);
        }
    }
}

function rrmdir($dir) {
    foreach (scandir($dir) as $f) {
        if ($f === '.' || $f === '..') continue;
        $p = "$dir/$f";
        if (is_dir($p) && !is_link($p)) rrmdir($p); else unlink($p);
    }
    rmdir($dir);
}

/* Creates the directory of a new job and returns its identifier. */
function new_job() {
    if (!is_dir(WEBDRIMM_OUTPUTS) || !is_writable(WEBDRIMM_OUTPUTS)) {
        fail("The output directory " . WEBDRIMM_OUTPUTS . " is not writable by the web server.");
    }
    cleanup_jobs();
    do {
        $id = bin2hex(random_bytes(8));
    } while (file_exists(job_dir($id)));
    mkdir(job_dir($id), 0755);
    mkdir(job_dir($id) . '/files', 0755);
    return $id;
}

/* Error message of an upload, or '' if the file was received. */
function upload_error($field) {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return 'missing';
    $f = $_FILES[$field];
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE ||
        $f['size'] > WEBDRIMM_MAX_UPLOAD) {
        return 'too large (at most ' . round(WEBDRIMM_MAX_UPLOAD / 1048576, 1) . ' MB)';
    }
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) return 'not received';
    return '';
}

function has_upload($field) {
    return upload_error($field) !== 'missing';
}

/* Stores an uploaded file in files/<name> of the job; returns the path relative to the job. */
function save_upload($field, $id, $name, $label, &$errors) {
    $e = upload_error($field);
    if ($e !== '') {
        $errors[] = "$label: file $e.";
        return null;
    }
    $rel = "files/$name";
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], job_dir($id) . '/' . $rel)) {
        $errors[] = "$label: the file could not be stored.";
        return null;
    }
    return $rel;
}

/* The alphabet chosen in the form, as a path usable from the job directory. */
function alphabet_arg($id, &$errors) {
    $a = posted('alphabet');
    $builtin = array('DNA', 'RNA', 'Protein');
    if (in_array($a, $builtin, true)) {
        return realpath(__DIR__ . "/files/$a.alpha");
    }
    if ($a === 'Other') {
        return save_upload('alpha_file', $id, 'alphabet.alpha', 'Alphabet file', $errors);
    }
    $errors[] = 'Unknown alphabet.';
    return null;
}

/* A model file must only contain numbers (DRIMM does not check its input). */
function check_model_file($id, $rel, &$errors) {
    if ($rel === null) return;
    $txt = file_get_contents(job_dir($id) . '/' . $rel);
    $tokens = preg_split('/\s+/', trim($txt));
    foreach ($tokens as $t) {
        if (!is_numeric($t)) {
            $errors[] = 'Model file: it must be a configuration file written by DRIMM ' .
                        '(numbers only, found "' . substr($t, 0, 20) . '").';
            return;
        }
    }
    if (count($tokens) < 6) $errors[] = 'Model file: too short.';
}

/* Output files of a finished job (not the inputs, the messages or the hidden files). */
function job_output_files($id) {
    $dir = job_dir($id);
    $files = array();
    foreach (scandir($dir) as $f) {
        if ($f[0] === '.' || is_dir("$dir/$f") || $f === 'stdout.txt' || $f === 'stderr.txt') continue;
        $files[] = $f;
    }
    return $files;
}

/* Command limiting the running time: timeout (Linux, FreeBSD), gtimeout (macOS with the
   GNU coreutils), or '' if neither exists (the jobs are then not limited). */
function timeout_command() {
    foreach (array('timeout', 'gtimeout') as $c) {
        $out = array();
        exec('command -v ' . $c . ' 2>/dev/null', $out, $status);
        if ($status === 0 && $out) return $c;
    }
    return '';
}

/* Command line (array of arguments) -> shell string with every argument quoted. */
function shell_line($argv) {
    return implode(' ', array_map('escapeshellarg', $argv));
}

/* Readable command line: program name without its directory, job paths kept relative. */
function display_line($argv) {
    $out = array(basename($argv[0]));
    foreach (array_slice($argv, 1) as $a) {
        $out[] = (strpos($a, '/') === 0) ? basename($a) : $a;
    }
    return implode(' ', $out);
}

/*
 * Starts the commands of a job in the background, in the directory of the job.
 * The standard outputs go to stdout.txt and stderr.txt; .lock exists while the
 * job runs and .status holds the exit codes.
 */
function launch_job($id, $commands) {
    $dir = job_dir($id);
    $script = "cd " . escapeshellarg($dir) . "\n";
    $readable = '';
    foreach ($commands as $argv) {
        $line = shell_line($argv);
        $limit = timeout_command();
        if (WEBDRIMM_TIMEOUT > 0 && $limit !== '') $line = $limit . ' ' . WEBDRIMM_TIMEOUT . ' ' . $line;
        $script .= "$line >> stdout.txt 2>> stderr.txt; echo $? >> .status\n";
        $readable .= display_line($argv) . "\n";
    }
    $script .= "rm -f .lock\n";
    /* Files given by absolute path (alphabets of the server): put in the archive of the job. */
    $inputs = array();
    foreach ($commands as $argv) {
        foreach (array_slice($argv, 1) as $a) {
            if (strpos($a, '/') === 0 && is_file($a)) $inputs[$a] = true;
        }
    }
    file_put_contents("$dir/.inputs", implode("\n", array_keys($inputs)));
    file_put_contents("$dir/.commands", $readable);
    file_put_contents("$dir/.job.sh", $script);
    touch("$dir/.lock");
    exec('nohup sh ' . escapeshellarg("$dir/.job.sh") . ' > /dev/null 2>&1 &');
    header('Location: results.php?id=' . $id);
    exit;
}
