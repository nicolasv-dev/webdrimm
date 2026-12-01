<?php
require_once __DIR__ . '/lib.php';
page_header('WebDRIMM - Analysis', 'analysis');
$mb = round(WEBDRIMM_MAX_UPLOAD / 1048576, 1);
?>
<form action="run_analysis.php" method="post" enctype="multipart/form-data" onsubmit="return checkAnalysisForm();">
<input type="hidden" name="MAX_FILE_SIZE" value="<?php echo WEBDRIMM_MAX_UPLOAD; ?>" />

<fieldset class="allvar box"><legend>Model (mandatory)</legend>
<label>Model file</label> <input type="file" name="config_file" id="config_file" />
<?php echo help_icon('help_modelfile.html', 'Model file'); ?>
<small>a file <code>*.config*.out</code> written by DRIMM (see the <a href="model.php">Model</a> page)</small><br />
<label>Alphabet</label>
<select name="alphabet" id="alphabet" onchange="toggleAlphabet();">
  <option value="DNA" selected="selected">DNA</option>
  <option value="RNA">RNA</option>
  <option value="Protein">Protein</option>
  <option value="Other">Other</option>
</select>
<span id="alpha" class="hidden"> your alphabet file <input type="file" name="alpha_file" id="alpha_file" /></span>
<?php echo help_icon('help_alpha.html', 'Alphabet'); ?>
</fieldset>

<fieldset class="allvar box"><legend>Analysis (at least one)</legend>
<table class="choice"><tr>
<td class="framed top">
  <input type="checkbox" name="pvalue" id="pvalue" value="1" /> <b>1. P-value of a word count</b><br /><br />
  <label>Word</label> <input type="text" size="10" name="word" id="word" /><br />
  <label>Observed number of occurrences</label> <input type="text" name="occurrences" id="occurrences" size="5" />
</td>
<td class="framed top">
  <input type="checkbox" name="wp" id="wp" value="1" /> <b>2. Probabilities of a word</b><br /><br />
  <label>Word</label> <input type="text" name="word2" id="word2" size="10" /><br />
  from position <input type="text" name="in" id="in" size="6" /> to <input type="text" name="out" id="out" size="6" />
</td>
<td class="framed top">
  <input type="checkbox" name="kmer" id="kmer" value="1" /> <b>3. Probabilities of the k-mers of a sequence</b><br /><br />
  <label>k</label> <input type="text" name="length" id="length" size="2" /><br />
  from position <input type="text" name="in2" id="in2" size="6" /> to <input type="text" name="out2" id="out2" size="6" /><br />
  <label>Sequence file (&lt; <?php echo $mb; ?> MB)</label> <input type="file" name="sequence_file" id="sequence_file" />
  <?php echo help_icon('help_seqfile.html', 'Sequence file'); ?>
</td>
</tr></table>
</fieldset>

<div class="center"><input type="submit" value="Calculate" /></div>
</form>
<?php page_footer(); ?>
