<?php
require_once __DIR__ . '/lib.php';
page_header('WebDRIMM - Download', 'download');
?>
<h1>DRIMM &ndash; Drifting Markov Models</h1>

<p>DRIMM is a command-line software, written in C++, for drifting Markov models. It
provides four programs:</p>
<ol>
<li><code>DRIMM</code>: estimation of a DMM (polynomial, softmax and spline drifts),
  log-likelihood, AIC, BIC, stationary laws, distributions, simulation, reliability measures;</li>
<li><code>PVALUEdmm</code>: exact p-value of the number of occurrences of a word under a DMM;</li>
<li><code>PROBAword</code>: probability of a word at each position;</li>
<li><code>PROBAlength</code>: probability of the word of a given length that occurs at each position.</li>
</ol>
<p>The command-line help of each program is on the <a href="help.php#programs">Help</a> page.</p>

<h2>Download</h2>
<p>This server runs DRIMM 2.7. The source code of DRIMM and of WebDRIMM, with all their
versions since DRIMM 1.1 (2007), is available on PLMLab and GitHub:</p>
<ul>
<li>DRIMM: <a href="https://plmlab.math.cnrs.fr/lmrs/statistique/drimmc">plmlab.math.cnrs.fr/lmrs/statistique/drimmc</a>
  (mirror: <a href="https://github.com/nicolasv-dev/drimmC">github.com/nicolasv-dev/drimmC</a>);</li>
<li>WebDRIMM: <a href="https://plmlab.math.cnrs.fr/lmrs/statistique/webdrimm">plmlab.math.cnrs.fr/lmrs/statistique/webdrimm</a>
  (mirror: <a href="https://github.com/nicolasv-dev/webdrimm">github.com/nicolasv-dev/webdrimm</a>).</li>
</ul>
<p>DRIMM requires C++ and Fortran 77 compilers and the GSL library; it is built with
<code>./configure &amp;&amp; make</code>. The R package
<a href="https://CRAN.R-project.org/package=drimmR">drimmR</a> also estimates polynomial DMMs.</p>

<h2 id="license">License</h2>
<p>DRIMM and WebDRIMM are free software, distributed under the
<a href="https://www.gnu.org/licenses/gpl-3.0.html">GNU General Public License, version 3</a>.</p>

<h2 id="contact">Contact and credits</h2>
<p>For bugs and suggestions, please open an issue on GitHub
(<a href="https://github.com/nicolasv-dev/webdrimm/issues">WebDRIMM</a>,
<a href="https://github.com/nicolasv-dev/drimmC/issues">DRIMM</a>) or write to Nicolas Vergne
(nicolas.vergne&nbsp;at&nbsp;univ-rouen.fr), Laboratoire de Math&eacute;matiques Rapha&euml;l Salem,
Universit&eacute; de Rouen Normandie.</p>
<p>Authors of WebDRIMM: see the file
<a href="https://plmlab.math.cnrs.fr/lmrs/statistique/webdrimm/-/blob/master/AUTHORS">AUTHORS</a>.</p>
<?php page_footer(); ?>
