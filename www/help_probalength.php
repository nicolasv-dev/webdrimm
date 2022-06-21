<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
    <link rel="stylesheet"  type="text/css" href="./Template/css/style.css" />
    <link rel="stylesheet" type="text/css" href="./Template/css/style_blue.css" />
    <title>Help on PROBAlength</title>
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

                    
<h1 class="sectionedit1" id="help_probalength">Help PROBAlength</h1>
<div class="level1">

<p>
This program is dedicated to the computation, at each position of the sequence of the probability of appearance of the word of size &lt;word_size&gt; who appears at this position according to a Drifting Markov Model (DMM).
</p>

</div>

<h2 class="sectionedit2" id="description_of_parameters">Description of parameters</h2>
<div class="level2">

<p>
<strong> -w &lt;word size&gt;</strong>  Size of words.
</p>

<p>
<strong> -a &lt;alphabet_file&gt;</strong>  A file describing the alphabet to use.
</p>

<p>
<strong> -s &lt;sequences_file&gt;</strong>  A file containing sequences. One model for all sequences.
</p>

<p>
<strong> -out &lt;basename&gt;</strong>  Basename for all ouput files.
</p>


<p>
<strong> [-pos &lt;in&gt; &lt;out&gt;]</strong> Compute the probabilities of the word for positions in to out.
</p>

<p>
<strong> -cf &lt;config_file&gt;</strong>  DMM is given by the config_file.
</p>

<p>
<strong> -h </strong> Print this help.
</p>

</div>

<h2 class="sectionedit3" id="examples">Examples</h2>
<div class="level2">
<span class="code">PROBAlength -w 3 -a dna.alpha -s lambda.fa -out three -Poly -cf config.out</span>

</div>


<?php include("footer.php"); ?>
	   </div>

      </div> <!-- end of page-bis -->
      
    </div> <!-- end of page -->
  </body>
</html>
