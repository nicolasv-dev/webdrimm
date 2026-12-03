<?php
/*
 * WebDRIMM configuration.
 *
 * Each value can be overridden by an environment variable of the same name
 * (for instance in the Apache configuration: SetEnv WEBDRIMM_BIN /opt/drimm/bin).
 */

function webdrimm_env($name, $default) {
    $v = getenv($name);
    return ($v === false || $v === '') ? $default : $v;
}

/* Directory containing the DRIMM (2.8.1 or later) programs DRIMM, PVALUEdmm, PROBAword, PROBAlength. */
define('WEBDRIMM_BIN', webdrimm_env('WEBDRIMM_BIN', __DIR__ . '/../bin'));

/* Directory where the jobs are stored; it must be writable by the web server
   and reachable from the web (results are downloaded from it). */
define('WEBDRIMM_OUTPUTS', webdrimm_env('WEBDRIMM_OUTPUTS', __DIR__ . '/outputs'));
define('WEBDRIMM_OUTPUTS_URL', webdrimm_env('WEBDRIMM_OUTPUTS_URL', 'outputs'));

/* Maximal size of an uploaded file, in bytes. */
define('WEBDRIMM_MAX_UPLOAD', (int) webdrimm_env('WEBDRIMM_MAX_UPLOAD', 2 * 1024 * 1024));

/* Maximal running time of a job, in seconds (0: no limit). */
define('WEBDRIMM_TIMEOUT', (int) webdrimm_env('WEBDRIMM_TIMEOUT', 600));

/* Jobs older than this number of days are deleted when a new job is submitted (0: never). */
define('WEBDRIMM_KEEP_DAYS', (int) webdrimm_env('WEBDRIMM_KEEP_DAYS', 7));

/* Bounds checked on the form (the web server is shared: keep the jobs small). */
define('WEBDRIMM_MAX_ORDER', 6);
define('WEBDRIMM_MAX_DEGREE', 10);
define('WEBDRIMM_MAX_SEGMENTS', 20);
define('WEBDRIMM_MAX_NAR', 50);
define('WEBDRIMM_MAX_SIMU', 100);

/* Version of the interface. */
define('WEBDRIMM_VERSION', '2.0');
