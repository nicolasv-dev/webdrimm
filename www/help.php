<?php
require_once __DIR__ . '/lib.php';
page_header('WebDRIMM - Help', 'help');
?>
<h1>WebDRIMM help</h1>

<p>WebDRIMM is a web interface for DRIMM, a software dedicated to <b>drifting Markov models</b>
(DMM) [1, 2]. A DMM is a Markov chain of order <i>k</i> whose transition matrix changes
(drifts) along the sequence: at position <i>t</i> of a sequence of length <i>n</i>, the
transition matrix is &Pi;<sub>t/n</sub>, for instance
&Pi;<sub>t/n</sub> = (1 &minus; t/n) &Pi;<sub>0</sub> + (t/n) &Pi;<sub>1</sub> for a linear drift.
More generally, &Pi;<sub>t/n</sub> is a polynomial or a spline function of t/n.</p>

<p>The interface has two working pages: <a href="#model">Model</a> estimates a DMM and
computes its characteristics; <a href="#analysis">Analysis</a> computes word statistics
under a DMM. Each job runs on the server; its page shows the command lines that were run,
so that they can be run again with DRIMM installed on a computer (see
<a href="download.php">Download</a>).</p>

<h2 id="alphabet">Alphabet</h2>
<p>DNA, RNA and protein alphabets are provided; any other alphabet can be given in a file
with one letter per line, followed by its synonyms (beware of lower and upper case), and
possibly by ": " and its complement. A line starting with "?" lists the tokens that are
not valid (for instance n for DNA). Separate the tokens with spaces. The DNA alphabet is:</p>
<pre class="out"><?php echo h(file_get_contents(__DIR__ . '/files/DNA.alpha')); ?></pre>
<p>The order of the letters in this file is the order of the states in the outputs (and in
the reliability measures).</p>

<h2 id="model">The Model page</h2>
<h3>Model construction</h3>
<p>Either a model is estimated from sequences, or a model file written by DRIMM is given.</p>
<ul>
<li><b>Drift</b> (option of DRIMM):
  <ul>
  <li><b>Poly</b> (<code>-Poly</code>): polynomial drift of degree <i>d</i>, written with
      stochastic matrices &Pi;<sub>i/d</sub>, least squares estimation;</li>
  <li><b>PolyM</b> (<code>-PolyM</code>): the same polynomial drift, with matrices that are
      not necessarily stochastic;</li>
  <li><b>Softmax</b> (<code>-Softmax</code>, new in DRIMM 2.7): polynomial of degree <i>d</i>
      on the logit scale, maximum likelihood estimation; all the transition matrices are
      stochastic, so high degrees can be used;</li>
  <li><b>SpM</b> (<code>-SpM</code>): polynomial splines of degree <i>d</i> on <i>N</i> segments;</li>
  <li><b>SpH</b> and <b>Spl</b> (<code>-SpH</code>, <code>-Spl</code>): C<sup>1</sup> cubic
      splines on <i>N</i> segments, estimated by <i>N<sub>ar</sub></i> allers-retours
      (block Gauss&ndash;Seidel iterations).</li>
  </ul>
  The least squares estimators may give negative probabilities: they are set to 0 and the
  rows are normalized.</li>
<li><b>Sequence file</b>: FASTA or multi-FASTA format.
<pre class="out"><?php echo h(file_get_contents(__DIR__ . '/files/sequences.fa')); ?></pre>
  With several sequences, DRIMM computes one model per sequence, the mean of the models of
  the sequences, or one model for all the sequences (counts over all the sequences). The
  sequences may have different lengths. For the mean of the models, each sequence
  <i>X</i><sub>0</sub> &hellip; <i>X<sub>m</sub></i> is a complete trajectory of its own
  length: its transitions are at the positions <i>t</i>/<i>m</i>. For one model for all the
  sequences, they are the beginnings of trajectories of the same length <i>n</i>, the length
  of the longest sequence &minus; 1: the transitions are at the positions <i>t</i>/<i>n</i>
  (the shorter sequences are truncated). These are the defaults of <code>fit_dmm()</code> in
  the R package drimmR (<code>fit.method = "mean"</code> and <code>"sum"</code>). The
  log-likelihood, AIC and BIC of each estimation sequence use the same positions.</li>
<li><b>Order</b> <i>k</i> of the Markov chain and <b>degree</b> <i>d</i> of the drift.</li>
<li><b>Model size</b> (optional, not for splines): length <i>n</i> of the drift, the same for
  all the sequences (positions <i>t</i>/<i>n</i>), when the
  sequence is only a part of a longer trajectory [3].</li>
<li><b>Log-likelihood, AIC, BIC</b> of the estimation sequences, to choose the order, the
  degree or the kind of drift.</li>
<li><b>Model file</b>: a file <code>*.config*.out</code> written by a previous run, see the
  <a href="#modelfile">format</a> below.</li>
</ul>

<h3>Model characteristics</h3>
<ul>
<li>Log-likelihood, AIC or BIC of other sequences under the model.</li>
<li>Stationary laws and marginal distributions of the letters along the whole sequence or
  between two positions; transition matrices at each position.</li>
<li>Reliability, availability, maintainability, BMP-failure rate and RG-failure rate between
  two positions [3]: the first <i>s</i><sub>1</sub> letters of the alphabet are the working
  states, the others the failure states.</li>
</ul>

<h3>Simulation</h3>
<p>Sequences are simulated under the estimated (or given) model.</p>

<h2 id="analysis">The Analysis page</h2>
<p>A model file and its alphabet are given; one or several analyses are run.</p>
<ol>
<li><b>P-value</b> (program <code>PVALUEdmm</code>): exact p-value of the observed number
  N<sub>obs</sub> of occurrences of a word: P(N &ge; N<sub>obs</sub>) if the word is
  over-represented (N<sub>obs</sub> &ge; E(N)), P(N &le; N<sub>obs</sub>) otherwise. The
  word is recognized by an automaton and the distribution of its count under the DMM is
  computed exactly. The order of the model must be at least 1 and the word must be longer
  than the order.</li>
<li><b>Word probabilities</b> (<code>PROBAword</code>): probability of occurrence of the word
  at each position between the two given positions.</li>
<li><b>K-mer probabilities</b> (<code>PROBAlength</code>): at each position of the given
  sequence, probability of the word of length <i>k</i> that occurs at this position.</li>
</ol>

<h2 id="modelfile">Model files</h2>
<p>Each estimation writes a configuration file <code>drimm.config_&lt;num&gt;.out</code>
(<code>config_sm</code> or <code>config_ss</code> for several sequences). It contains the kind
of drift (0: Poly, 4: PolyM, 5: Softmax, 1: SpM, 2: SpH, 3: Spl), the size of the alphabet,
the size of the model, the order, the degree, then the parameter matrices. Only numbers are
allowed. Example (<a href="files/lambda_poly1.config.out">lambda_poly1.config.out</a>, linear
DMM of order 1 of the phage lambda genome):</p>
<pre class="out"><?php echo h(file_get_contents(__DIR__ . '/files/lambda_poly1.config.out')); ?></pre>

<h2 id="examples">Example data</h2>
<ul>
<li><a href="files/lambda.fa">lambda.fa</a>: genome of the bacteriophage lambda (48,502 bp);</li>
<li><a href="files/sequences.fa">sequences.fa</a>: two short sequences;</li>
<li><a href="files/lambda_poly1.config.out">lambda_poly1.config.out</a>: a model file.</li>
</ul>
<p>For instance, estimate a model of order 1 and degree 1 on lambda.fa, then compute on the
Analysis page the p-value of the 5 occurrences of the EcoRI site <code>gaattc</code>: about
16.1 occurrences are expected and P(N &le; 5) = 0.0012.</p>

<h2 id="programs">Command-line help of the programs</h2>
<?php
foreach (array('DRIMM', 'PVALUEdmm', 'PROBAword', 'PROBAlength') as $p) {
    $path = WEBDRIMM_BIN . "/$p";
    echo "<h3>$p</h3>\n";
    if (is_executable($path)) {
        $lines = array();
        exec(escapeshellarg($path) . ' -h 2>&1', $lines);
        echo "<pre class=\"out\">" . h(implode("\n", $lines)) . "</pre>\n";
    } else {
        echo "<p>Not installed on this server.</p>\n";
    }
}
?>

<h2>References</h2>
<ol>
<li>N. Vergne (2008). Drifting Markov models with polynomial drift and applications to DNA
  sequences. <i>Statistical Applications in Genetics and Molecular Biology</i>, 7(1).
  <a href="https://doi.org/10.2202/1544-6115.1326">doi:10.2202/1544-6115.1326</a></li>
<li>N. Vergne (2008). <i>Cha&icirc;nes de Markov r&eacute;gul&eacute;es pour l'analyse de
  s&eacute;quences biologiques</i>. PhD thesis, Universit&eacute; d'&Eacute;vry Val d'Essonne.</li>
<li>V. S. Barbu, N. Vergne (2019). Reliability and survival analysis for drifting Markov
  models: modeling and estimation. <i>Methodology and Computing in Applied Probability</i>,
  21, 1407&ndash;1429. <a href="https://doi.org/10.1007/s11009-018-9682-8">doi:10.1007/s11009-018-9682-8</a></li>
</ol>
<?php page_footer(); ?>
