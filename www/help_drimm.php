<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
    <link rel="stylesheet"  type="text/css" href="./Template/css/style.css" />
    <link rel="stylesheet" type="text/css" href="./Template/css/style_blue.css" />
    <title>Help on DRIMM</title>
  </head>      
  <body>
    
    <div id="page"> <!-- beginning of page -->
      
      <div id="page-bis"> <!-- beginning of page-bis -->
	
	<div id="content"> <!-- beginning of content -->
	  
	  <ul id='log_frame'><li/></ul>
	  <div id="header">
	    <span id='logo'>
	      <a href="index.php">D<span class="logo_color">R</span>IM<span class="logo_color">M</span></a>
	    </span>
	  </div> 
          <?php include("menu.php"); ?>	  
	  <br /><br />
          <br /><br />
	  

<h1 class="sectionedit1" id="help_drimm">Help DRIMM</h1>
<div class="level1">

<p>
This program is dedicated to the estimation and the use of Drifting Markov Models (DMM).
</p>

</div>

<h2 class="sectionedit2" id="two_different_ways_to_use">Two different ways to use</h2>
<div class="level2">
<ol>
<li class="level1"><div class="li"> DMM is estimated on a sequence.</div>
</li>
<li class="level1"><div class="li"> DMM is given in a model file.</div>
</li>
</ol>

</div>

<h2 class="sectionedit3" id="description_of_parameters">Description of parameters</h2>
<div class="level2">

<p>
<strong> -SpM </strong> Estimation by splines M. -N must be used.<br/>

</p>

<p>
<strong>-SpH </strong> Estimation by splines H. -N and -Nar must be used.
</p>

<p>
<strong>-Spl</strong> Estimation by splines. -N and -Nar must be used.
</p>

<p>
<strong>-Poly</strong> Estimation by polynom (stochastic matrices).
</p>

<p>
<strong> -PolyM</strong> Estimation by polynom (no stochastic matrices).
</p>

<p>
<strong> -out &lt;basename&gt; </strong> Basename for all output files. Output &#039;basename.config_&lt;num&gt;.out&#039; with -s.  Output &#039;basename.config_sm.out&#039; with -sm. Output &#039;basename.config_ss.out&#039; with -ss. Output &#039;basename.config.out&#039; with -cf.
</p>

<p>
<strong> -a &lt;alphabet_file&gt; </strong> A file describing the alphabet to use.
</p>

<p>
<strong>-s &lt;sequence_file&gt;</strong>A file containing file of sequences. DMM is estimated on each sequence (Use 1). At least one of -s or -sm or -ss must be used
</p>

<p>
<strong>-sm &lt;sequence_mean_file&gt;</strong> A file containing file of sequences. DMM is estimated as a mean of DDM on each sequence (Use 1). At least one of -s or -sm or -ss must be used
</p>

<p>
<strong> -ss &lt;sequence_sum_file&gt; </strong>A file containing file of sequences. DMM is estimated over all the sequences (Use 1). At least one of -s or -sm or -ss must be used
</p>
  
<p>
<strong> -n &lt;model_size&gt;0&gt; or &lt;model_size_file&gt;</strong> A model size OR a file containing a model size for each sequence. At least one of -s or -sm or -ss must be used
</p>

<p>
<strong> -order &lt;order&gt;=0&gt;</strong>Order of the DMM (Use 1). Order must be &gt; 0 with -SpM or -SpH.
</p>

<p>
<strong> -deg &lt;degree&gt;=0&gt; </strong> Degree of the DMM (Use 1). Degree is useless with -SpH and -Spl. Degree is 3.
</p>

<p>
<strong>-N &lt;Number of segments&gt;0&gt; </strong> Number of segments in the case of estimation by splines.
</p>

<p>
<strong>-Nar &lt;Number of segments&gt;0&gt; </strong> Number of aller retour with -Spl and -SpH.
</p>

<p>
<strong>-cf &lt;model_file&gt; </strong> DMM is given by the &lt;model_file&gt; (Use 2). Must be used with -Poly, -PolyM, -Spl, -SpM, or -SpH.
</p>

<p>
<strong> -L  </strong> Compute the log-likelihood on the estimated sequences (Use 1). Can not be used with -sm or -ss
</p>

<p>
<strong>-AIC </strong>Compute the AIC on the estimated sequences (Use 1). Can not be used with -sm or -ss
</p>

<p>
<strong>-BIC  </strong>Compute the BIC on the estimated sequences (Use 1). Can not be used with -sm or -ss
</p>

<p>
<strong>-l &lt;sequence_file_l&gt; </strong>Compute the log-likelihood on &lt;sequence_file_l&gt;.
</p>

<p>
<strong>-aic &lt;sequence_file_aic&gt;</strong>Compute the aic on &lt;sequence_file_aic&gt;.
</p>

<p>
<strong>-bic &lt;sequence_file_bic&gt; </strong> Compute the bic on &lt;sequence_file_bic&gt;.
</p>

<p>
<strong>-law </strong>Compute the stationary law of the DMM. basename.trace_stat_&lt;num&gt;.out is an output containing the stationary law. &lt;num&gt; is an integer designing the number of the sequence.
</p>

<p>
<strong>-slaw &lt;in&gt;0&gt; &lt;out&gt;0&gt; </strong> Compute the stationary law of the DMM between &lt;in&gt; and &lt;out&gt;. basename.trace_stat_segment_&lt;num&gt;.out is an output containing the stationary law. &lt;num&gt; is an integer designing the number of the sequence.
</p>

<p>
<strong>-dist </strong> Compute distributions of the DMM. basename.trace_dist_&lt;num&gt;.out is an output containing the distributions. &lt;num&gt; is an integer designing the number of the sequence.
</p>

<p>
<strong>-sdist &lt;in&gt;0&gt; &lt;out&gt;0&gt;</strong> Compute the distribution of the DMM between &lt;in&gt; and &lt;out&gt;. basename.trace_dist_segment_&lt;num&gt;.out is an output containing the distributions. &lt;num&gt; is an integer designing the number of the sequence.
</p>

<p>
<strong>-R &lt;s1&gt;0&gt; &lt;in&gt;0&gt; &lt;out&gt;0&gt;</strong> Compute the reliability of the DMM between &lt;in&gt; and &lt;out&gt;. basename.trace_R_&lt;num&gt;.out is an output containing the distributions. &lt;num&gt; is an integer designing the number of the sequence.
</p>
<p>
<strong>-A &lt;s1&gt;0&gt; &lt;in&gt;0&gt; &lt;out&gt;0&gt;</strong> Compute the pointwise availability of the DMM between &lt;in&gt; and &lt;out&gt;. basename.trace_A_&lt;num&gt;.out is an output containing the distributions. &lt;num&gt; is an integer designing the number of the sequence.
</p>
<p>
<strong>-M &lt;s1&gt;0&gt; &lt;in&gt;0&gt; &lt;out&gt;0&gt;</strong> Compute the maintainability of the DMM between &lt;in&gt; and &lt;out&gt;. basename.trace_M_&lt;num&gt;.out is an output containing the distributions. &lt;num&gt; is an integer designing the number of the sequence.
</p>
<p>
<strong>-lb &lt;s1&gt;0&gt; &lt;in&gt;0&gt; &lt;out&gt;0&gt;</strong> Compute the BMP-failure rate of the DMM between &lt;in&gt; and &lt;out&gt;. basename.trace_lb_&lt;num&gt;.out is an output containing the distributions. &lt;num&gt; is an integer designing the number of the sequence.
</p>
<p>
<strong>-r &lt;s1&gt;0&gt; &lt;in&gt;0&gt; &lt;out&gt;0&gt;</strong> Compute the RG-failure rate of the DMM between &lt;in&gt; and &lt;out&gt;. basename.trace_r_&lt;num&gt;.out is an output containing the distributions. &lt;num&gt; is an integer designing the number of the sequence.
</p>

 
<p>
<strong>-pi </strong> Return files &#039;basename.Pit_&lt;num&gt;.out&#039; or &#039;basename.Pit_sm.out&#039; or basename.Pit.out&#039; or &#039;basename.Pit_ss.out&#039; containing the matrix Pi_t for all t. &lt;num&gt; is an integer designing the number of the sequence
</p>

<p>
<strong>-simu</strong> Return files &#039;basename.simulation_&lt;num&gt;.out&#039; or &#039;basename.simulation_sm.out&#039; or &#039;basename.simulation_ss.out&#039; or basename.simulation.out&#039; containing a sequence simulated by the DMM. &lt;num&gt; is an integer designing the number of the sequence.
</p>

<p>
<strong>-nv</strong> Mode &#039;not verbose&#039;.
</p>

<p>
<strong>-h </strong> Print this help.
</p>

</div>

<h2 class="sectionedit4" id="examples">Examples</h2>
<div class="level2">
<span class="code">DRIMM -Poly -order 1 -deg 2 -a dna.alpha -s lambda.fa -out lambda</span>

<p>
for the estimation of a polynomial DMM (order 1 and degree 2) on the phage Lambda.
</p>
<span class="code">DRIMM -SpM -N 2 -order 1 -deg 3 -a dna.alpha -s lambda.fa -out lambda</span>

<p>
for the estimation of a DMM with polynomial splines (order 1 and degree 3 with 2 segments) on the phage Lambda.
</p>

</div>
<?php include("footer.php"); ?>
    </div>
 	
      </div> <!-- end of page-bis -->
      
    </div> <!-- end of page -->
  </body>
</html>
