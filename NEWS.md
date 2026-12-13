# WebDRIMM news

## WebDRIMM 2.0 (2026)

* Runs DRIMM 2.8.5 (DRIMM 2.7: new drifts **Softmax** (polynomial on the logit scale, maximum
  likelihood), **SpH** and **Spl** (C1 cubic splines, with their number of allers-retours);
  log-likelihood, AIC and BIC of the estimation sequences; exact p-values of word counts
  under drifting models; DRIMM 2.8: checked model files, PROBAword and PROBAlength over
  all the positions; DRIMM 2.8.1: model size n for a sequence X_0 .. X_n, also when it is
  given in the form; DRIMM 2.8.2: simulation, p-values and distributions of the models of
  order >= 2; DRIMM 2.8.3: exact word probabilities; DRIMM 2.8.4: several sequences of
  different lengths, for the mean of the models (complete trajectories) and for one model
  for all the sequences (truncated trajectories), also in their log-likelihood, AIC and BIC;
  DRIMM 2.8.5: documentation). The version of DRIMM shown on the
  pages is read from the installed programs.
* Security: every value of the forms is checked on the server and every argument is
  quoted before DRIMM is run; uploaded files are stored under fixed names; the results
  directory cannot execute scripts; job identifiers are random and checked.
* Corrections: several analyses can be run together (their commands were concatenated
  without separator); the user alphabet file is used (a field name was wrong); the DNA and RNA
  alphabets list the letters in the order of DRIMM (a, c, g, t/u; WebDRIMM 1 used a, g, c, t,
  so its model files did not match those of the command line) and the RNA alphabet has the
  right complements; order and degree are single integers, as required
  by DRIMM; the sizes of the uploaded files are checked.
* The results page shows the command lines that were run, so that the analysis can be
  reproduced with DRIMM on a computer, and the p-values in a table.
* "Download all the files": the results, the messages, the command lines and the input
  files of a job in one archive (.zip, or .tar.gz when the PHP extension zip is missing);
  the commands can be run again in the extracted directory.
* `INSTALL.md`: installation on a server (Linux, macOS, BSD, Windows with Docker or WSL;
  Apache or nginx; SELinux). The time limit of the jobs uses `timeout` or `gtimeout`
  (macOS), and `install_drimm.sh` accepts GNU make under another name (`MAKE=gmake`).
* Configuration in `www/config.php` (directory of the programs, of the results, time
  limit, lifetime of the results); `install_drimm.sh` builds DRIMM; Dockerfile; end-to-end
  tests (`tests/run_tests.sh`) and continuous integration.
* Help pages updated for DRIMM 2.7 and 2.8; the help of the programs is produced by the installed
  programs themselves. jQuery is no longer used.

## WebDRIMM 1 (2018-2022)

Web interface of DRIMM 2.1 to 2.5 on http://bioinfo.univ-rouen.fr/WebDRIMM (pages Model,
Analysis, Help and Download), presented at the 50èmes Journées de Statistique (2018).
