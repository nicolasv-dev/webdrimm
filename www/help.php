<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
    <link rel="stylesheet"  type="text/css" href="./Template/css/style.css" />
    <link rel="stylesheet" type="text/css" href="./Template/css/style_blue.css" />
    <title>WebDRIMM help</title>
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
	  
	  
	  <div style="text-align:justify;padding-left:10%;padding-right:10%"> <!-- beginning of text-align -->
	    
	    <h1>Help for using interface DRIMM</h1>
	   
	    DRIMM is a software dedicated to the estimation of Drifting Markov Models (see 1. and 2.). Drifting Markov models are Markov models where the transition matrix is different in each position of the sequence.
	    <ol>
	      <li>  Vergne, N. Drifting Markov Models with Polynomial Drift and Applications to DNA Sequences. Statistical Applications in Genetics Molecular Biology 2008, vol 7, issue 1. </li>
	      <li>  Vergne, N. Chaînes de Markov régulées pour l'analyse de séquences biologiques. PhD thesis, Université d'Evry val d'Essonne, 2008. </li>
	      <li>  Barbu, V. S. and Vergne, N. Reliability and survival analysis for drifting Markov models : modeling and estimation, submitted, 2018. </li>
	    </ol>
	    
	    DRIMM is also a command line software available <a href="download.php">here </a>.
	    <p> </p>
	     
	    <h3>Help for the "Model" page</h3>
	   
	    <fieldset class="allvar" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000"><b>Model</b></legend>
	      <fieldset class="allvar" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000">Model construction</legend>  
		
		An alphabet file have to be choosed (DNA, RNA or protein alphabet are only examples, any other alphabet file can be used). Use a initial file containing same size tokens (the letters of the alphabet)<br />
		<ul>
		  <li>on a same line, all the synonymous tokens (beware lower and upper case)<br />
		  </li>
		  <li>(if necessary) on a line beginning with a "?", single characters or tokens (same size than others) to declare a class of invalid tokens. NB: a default class contains all the tokens not declared (neither belonging to alphabet nor to known invalids)<br />
		  </li>
		  <li>(if necessary) their associated label (formally the common name) after a "-&gt;"
		  </li>
		  <li>(if necessary) their complementary after a ":" <br />
		    Beware the spaces between each tokens !<br />
		  </li>
		</ul>	
		
		This <a href="files/DNA.alpha">file</a> is an example of a alphabet file :
		<fieldset style="width:120px;font-family: Monospace; font-size: 10px; text-align: left;">
		  # dna <br />
		  a A : t T  <br />
		  g G : c C <br />
		  c C : g G <br />
		  t T : a A <br />
		  ? n N <br />
		</fieldset>
		
		Then, there is two ways to construct the model :
		<ol>    
		  <li>Input parameters : 
		    <ul>
		      <li> Choice of the estimation method (see 2. for details on methods)  : 
			<ul class="square">
			  <li> Poly for polynomial drift (models with Pi matrices) </li> 
			  <li> PolyM for polynomial drift (models with M matrices) </li>
			  <li> Spm for drift by polynomial splines </li>
			</ul>
		      </li>
		      <li> Input a sequence file : format fasta or multi-fasta is required. This <a href="files/sequences.fa">file</a> is an example of a sequence file :
			<fieldset style="width:360px;font-family: Monospace; font-size: 10px; text-align: left;">
			    >sequence 1 <br />
			    gggcggcgacctcgcgggttttcgctatttatgaaaattttccggtttaaggcgtttccgttcttcttcgtc<br />
			    ataacttaatgtttttatttaaaataccctctgaaaagaaaggaaacgacaggtgctgaaagcgaggctttt<br />
			    tggcctctgtcgtttccttt<br />
			    >sequence 2 <br />
			    cgaacagtcaggttaacaggctgcggcattttgtccgcgccgggcttcgctcactgttcaggccggagccac<br />
			    agaccgccgttgaatgggcggatgctaattactatctcccgaaagaatccgcataccaggaagggcgctggg<br />
			    aaacactgccctttcagcgg<br />
			</fieldset>
		      </li>
		      <li> Estimation on multi-fasta file : 
			<ul>
			  <li> "One model per sequence" computes one drifting Markov model by sequence</li>
			  <li> "A mean of all the models" computes a mean model on all the sequences (same size for all the sequences are required)</li>
			  <li> "A model on all the sequences" computes a model thanks to the counts on all the sequences (sequences have to be ordered by size)</li>
			</ul>
		      </li>
		      <li> Input the Markov order of the model and the drift degree </li>
		      <li> If SpM is choosed, input the number of segments for spline estimation</li>
		    </ul>
		  </li>
		  
		  <li>Input a model file.<br/>
		      This <a href="files/model.txt">file</a> is an example of a model file :
		  <fieldset style="width:360px;font-family: Monospace; font-size: 10px; text-align: left;">
		      0 // Estimation method use : 0 for polynomial model (with Pi matrices), 4 for polynomial model (with M matrices), 3 for polynomial splines.<br />
		      4 // Alphabet size (here, 4 for DNA alphabet).<br />
		      48502 // sequence size.<br />
		      1 // order of the Markov model. <br />
		      1 // polynom degree. <br />
		      <br />
		      0 // Parameters matrix at position 0x100% of the sequence.<br />
		      0.298791 0.238489 0.229768 0.232952 <br />
		      0.267692 0.261309 0.316911 0.154087 <br />
		      0.22357 0.291559 0.270963 0.213908 <br />
		      0.127634 0.406959 0.222956 0.242451 <br />
		      <br />
		      1 // Parameters matrix at position 1x100% of the sequence. <br />
		      0.314214 0.237198 0.214705 0.233883  <br />
		      0.292569 0.234896 0.259463 0.213073  <br />
		      0.293235 0.332625 0.189778 0.184361  <br />
		      0.200953 0.367587 0.194744 0.236716  <br />
		  </fieldset>
                  </li>
		  
		</ol>
		Finally, a basename for all the output files and an e-mail for sending results are required.
	      </fieldset><br/>
	      
	      <fieldset class="allvar" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000">Model characteristics</legend>
		<ul>
		  <li> Log-Likelihood, AIC or BIC of a sequence under the constructed model can be computed. By default, sequence file (if it exists) used for estimation is choosed.</li>
		  <li> Stationary law or distributions of each letter of the alphabet can be computed on the whole sequence or between two positions in the sequence. </li>
		  <li> Probabilities matrices on each position in the sequence can be computed.</li>
		  <li> Reliability, availability, maintainability, BMP-failure rate and RG-failure rate from one position (time) to another with a fixed number of working states (see (Barbu and Vergne, 2018)).
		</ul>				
	      </fieldset><br/>
	      <fieldset class="allvar" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000">Simulation</legend>
		There is the possibility to simulate a sequence under the constructed model.
	      </fieldset><br/>
	    </fieldset><br/>
	    
	     <h3>Help for the "Analysis" page</h3>
	   
	    <fieldset class="allvar" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000"><b>Analysis</b></legend>
	      Aide sur la page Analysis.
	      <fieldset class="allvar" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000">Model</legend>
		<ul>
		  <li>A model file have to be choosed.<br />
		  This <a href="files/model.txt">file</a> is an example of a model file :
		  <fieldset style="width:360px;font-family: Monospace; font-size: 10px; text-align: left;">
		      0 // Estimation method use : 0 for polynomial model (with Pi matrices), 4 for polynomial model (with M matrices), 3 for polynomial splines.<br />
		      4 // Alphabet size (here, 4 for DNA alphabet).<br />
		      48502 // sequence size.<br />
		      1 // order of the Markov model. <br />
		      1 // polynom degree. <br />
		      <br />
		      0 // Parameters matrix at position 0x100% of the sequence.<br />
		      0.298791 0.238489 0.229768 0.232952 <br />
		      0.267692 0.261309 0.316911 0.154087 <br />
		      0.22357 0.291559 0.270963 0.213908 <br />
		      0.127634 0.406959 0.222956 0.242451 <br />
		      <br />
		      1 // Parameters matrix at position 1x100% of the sequence. <br />
		      0.314214 0.237198 0.214705 0.233883  <br />
		      0.292569 0.234896 0.259463 0.213073  <br />
		      0.293235 0.332625 0.189778 0.184361  <br />
		      0.200953 0.367587 0.194744 0.236716  <br />
		  </fieldset>		  
		</li>
		<li> An alphabet file have to be choosed (DNA, RNA or protein alphabet are only examples, any other alphabet file can be used). Use a initial file containing same size tokens (the letters of the alphabet)<br />
		<ul>
		  <li>on a same line, all the synonymous tokens (beware lower and upper case)<br />
		  </li>
		  <li>(if necessary) on a line beginning with a "?", single characters or tokens (same size than others) to declare a class of invalid tokens. NB: a default class contains all the tokens not declared (neither belonging to alphabet nor to known invalids)<br />
		  </li>
		  <li>(if necessary) their associated label (formally the common name) after a "-&gt;"
		  </li>
		  <li>(if necessary) their complementary after a ":" <br />
		    Beware the spaces between each tokens !<br />
		  </li>
		</ul>	
	
		This <a href="files/DNA.alpha">file</a> is an example of a alphabet file :
		  <fieldset style="width:120px;font-family: Monospace; font-size: 10px; text-align: left;">
		      # dna <br />
		      a A : t T  <br />
		      g G : c C <br />
		      c C : g G <br />
		      t T : a A <br />
		      ? n N <br />
		  </fieldset>		  
		  </li>
		<li> Finally, a basename for all the output files and an e-mail for sending results are required. </li>
	     	</ul>
	
		One or more of the above applications can be choosed.
	      </fieldset><br/>
	      <fieldset class="allvar" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000">1- P-value</legend>
		A word and a number of occurrences <em> Nobs </em>  have to be given. The program computes the p-value for this word :
		<ul>
		  <li> If <em> Nobs </em>  is greater than the number expected by the model, then the probability, according to the given drifting Markov model,that the number of occurrences is greater than <em> Nobs </em> is computed. </li>
		  <li> If <em> Nobs </em>  is lesser than the number expected by the model, then the probability, according to the given drifting Markov model, that the number of occurrences is lesser than <em> Nobs </em> is computed.</li>
		  </ul>
	      </fieldset><br/>
	      <fieldset class="allvar" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000">2- Word probabilities</legend>
		A word, a start position and a end position have to be given. The program computes the probabilities, according to the given drifting Markov model, of appearance of the given word at each of the given positions.
	      </fieldset><br/>
	      <fieldset class="allvar" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000">3- K-mer probabilities</legend>
		A word size, a sequence file, a start position and a end position have to be given. The program computes the probabilities,  according to the given drifting Markov model, of appearance of the words, of a given size, which occur at each one of the given positions in the given sequence.
	      </fieldset><br/>
	    </fieldset>
	   
	    <h3>Help on an output file from DRIMM</h3>
	    
	    Output files are what will be used to generate graphs and analyze word frequency. More precisely, the file summarizes a few parameters and displays the transition matrices resulting from calculations on the sequence. These matrices represent the Markov model that would have given the sequence with the given parameters.<br />
	    Output files are generated by DRIMM, which can be accessed by the <a href="model.php">Estimate model</a> button, and are used by further software, which can be accessed by the <a href="analysis.php">Analyze model</a> button.<br />
	    
	    <br />
	  
	  </div> <!-- end of text-align -->
	  
	</div> <!-- end of content -->
	<?php include("footer.php"); ?>
      </div> <!-- end of page-bis -->
      
    </div> <!-- end of page -->
  </body>
</html>
