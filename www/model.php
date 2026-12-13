<?php
require_once __DIR__ . '/lib.php';
page_header('WebDRIMM - Model', 'model');
$mb = round(WEBDRIMM_MAX_UPLOAD / 1048576, 1);
?>
<form action="run_model.php" method="post" enctype="multipart/form-data" onsubmit="return checkModelForm();">
<input type="hidden" name="MAX_FILE_SIZE" value="<?php echo WEBDRIMM_MAX_UPLOAD; ?>" />

<fieldset class="allvar box"><legend>Model construction (mandatory)</legend>
<p>Estimate a drifting Markov model (DMM) from sequences, or give a model file written by
DRIMM. To compute word statistics with an existing model, use the <a href="analysis.php">Analysis</a> page.</p>

<label>Alphabet</label>
<select name="alphabet" id="alphabet" onchange="toggleAlphabet();">
  <option value="DNA" selected="selected">DNA</option>
  <option value="RNA">RNA</option>
  <option value="Protein">Protein</option>
  <option value="Other">Other</option>
</select>
<span id="alpha" class="hidden"> your alphabet file <input type="file" name="alpha_file" id="alpha_file" /></span>
<?php echo help_icon('help_alpha.html', 'Alphabet'); ?>
<br />

<table class="choice"><tr>
<td class="framed">
  <b>Estimate a model</b> <?php echo help_icon('help_seqfile.html', 'Sequence file'); ?><br /><br />
  <label>Drift</label>
  <select name="method" id="method" onchange="toggleMethod();">
    <option value="Poly" selected="selected">Poly: polynomial (stochastic matrices)</option>
    <option value="PolyM">PolyM: polynomial (no stochastic matrices)</option>
    <option value="Softmax">Softmax: polynomial on the logit scale</option>
    <option value="SpM">SpM: polynomial splines</option>
    <option value="SpH">SpH: C1 cubic splines</option>
    <option value="Spl">Spl: C1 cubic splines</option>
  </select><br />
  <label>Sequence(s) file (FASTA, &lt; <?php echo $mb; ?> MB)</label>
  <input type="file" name="sequence_file" id="sequence_file" /><br />
  <label>Compute</label>
  <select name="model_type" id="model_type">
    <option value="s" selected="selected">one model per sequence</option>
    <option value="sm">the mean of the models of the sequences</option>
    <option value="ss">one model for all the sequences</option>
  </select><br />
  <label>Order</label> <input type="text" size="2" id="order" name="order" value="1" />
  <span id="deg_field"><label>Degree</label> <input type="text" size="2" id="degree" name="degree" value="1" /></span><br />
  <span id="seg_field" class="hidden"><label>Number of segments</label> <input type="text" size="2" id="segments" name="segments" value="2" /></span>
  <span id="nar_field" class="hidden"><label>Number of allers-retours</label> <input type="text" size="2" id="nar" name="nar" value="10" /></span><br />
  <span id="size_field"><label title="n for a sequence X_0 .. X_n of n+1 letters">Model size n (optional; default: length of the sequence &minus; 1, of the longest one for one model for all)</label> <input type="text" size="10" id="size" name="size" value="" /></span><br />
  <input type="checkbox" name="L" value="1" id="L" /> log-likelihood,
  <input type="checkbox" name="AIC" value="1" id="AIC" /> AIC,
  <input type="checkbox" name="BIC" value="1" id="BIC" /> BIC on the estimation sequences
</td>
<td class="or">or</td>
<td class="framed top">
  <b>Give a model file</b> <?php echo help_icon('help_modelfile.html', 'Model file'); ?><br /><br />
  <input type="file" name="config_file" id="config_file" /><br />
  <small>a file <code>*.config*.out</code> written by DRIMM</small>
</td>
</tr></table>
</fieldset>

<fieldset class="allvar box"><legend>Model characteristics (optional)</legend>
<input type="checkbox" name="l" id="l" value="1" /> Log-likelihood of the sequence file <input type="file" name="l_file" id="l_file" /><br />
<input type="checkbox" name="aic" id="aic" value="1" /> AIC of the sequence file <input type="file" name="aic_file" id="aic_file" /><br />
<input type="checkbox" name="bic" id="bic" value="1" /> BIC of the sequence file <input type="file" name="bic_file" id="bic_file" />
<hr />
<input type="checkbox" name="law" value="1" id="law" /> Stationary laws on the whole sequence<br />
<input type="checkbox" name="slaw" value="1" id="slaw" /> Stationary laws from position <input type="text" name="slaw_in" id="slaw_in" size="5" /> to <input type="text" name="slaw_out" id="slaw_out" size="5" /><br />
<input type="checkbox" name="dist" value="1" id="dist" /> Distributions on the whole sequence<br />
<input type="checkbox" name="sdist" value="1" id="sdist" /> Distributions from position <input type="text" name="sdist_in" id="sdist_in" size="5" /> to <input type="text" name="sdist_out" id="sdist_out" size="5" /><br />
<input type="checkbox" name="pi" value="1" id="pi" /> Transition matrices at each position
<hr />
<p>Reliability measures: the states are the letters of the alphabet, in the order of the alphabet
file; the first <i>s</i><sub>1</sub> states are the working states.</p>
<?php
$rel = array('R' => 'Reliability', 'A' => 'Availability', 'M' => 'Maintainability',
             'lb' => 'BMP-failure rate', 'r' => 'RG-failure rate');
foreach ($rel as $k => $label) {
    echo "<input type=\"checkbox\" name=\"$k\" value=\"1\" id=\"$k\" /> $label from position " .
         "<input type=\"text\" name=\"{$k}_in\" id=\"{$k}_in\" size=\"5\" /> to " .
         "<input type=\"text\" name=\"{$k}_out\" id=\"{$k}_out\" size=\"5\" /> with " .
         "<input type=\"text\" name=\"{$k}_ws\" id=\"{$k}_ws\" size=\"2\" /> working states<br />\n";
}
?>
</fieldset>

<fieldset class="allvar box"><legend>Simulation (optional)</legend>
<input type="checkbox" name="simu" value="1" id="simu" /> Simulate
<input type="text" name="nbsimu" id="nbsimu" value="1" size="3" /> sequence(s)
</fieldset>

<div class="center"><input type="submit" value="Calculate" /></div>
</form>
<?php page_footer(); ?>
