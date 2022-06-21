<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  
  <head> 
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
    <script type = "text/javascript" src = "./form_check.js"></script>
    <script type = "text/javascript" src = "./jQuery/jquery.js"></script>
    <link rel="stylesheet"  type="text/css" href="./Template/css/style.css"/>
    <link rel="stylesheet" type="text/css" href="./Template/css/style_blue.css"/>
    <title>DRIMM analysis</title>
   <SCRIPT LANGUAGE="JavaScript">
     function affichage_popup(nom_de_la_page, nom_interne_de_la_fenetre) {
window.open (nom_de_la_page, nom_interne_de_la_fenetre, config="width=400, height=400, toolbar=no, menubar=no, scrollbars=no, resizable=no, location=no, directories=no, status=no") }
   </SCRIPT> 
    <script type="text/javascript">
      $(document).ready(function() {
       document.getElementById('dna').selected=true;
      });
    </script>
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
	  
	  <div>
	    <form enctype="multipart/form-data" action="analysis_results.php" method="post" onsubmit="return controlForm(document.form);">
	      <fieldset class="allvar" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000">Model (mandatory)</legend>
		<label>Model file (should be output file from previous use of DRIMM)</label>
		<input type="file" name="config_file" />
	      <a href="javascript:affichage_popup ('help_modelfile.html', 'Model file')"><img style="padding:0;border:none;vertical-align:middle" src="./images/help.gif" alt="help" /></a>
	<br />
	      <label>Alphabet: </label><select name="alphabet" id="alphabet" onChange="if (document.getElementById('alphabet').value=='Other') document.getElementById('alpha').style.visibility='visible'; else document.getElementById('alpha').style.visibility='hidden';">
		<option value="DNA.alpha" selected="selected" id="dna">DNA</option>
		<option value="RNA.alpha">RNA</option>
		<option value="Protein.alpha">Protein</option>
		<option value="Other">Other</option>
	      </select><span id="alpha" style="visibility:hidden"> or input your own alphabet <input type="file" name="alpha_file" id="alpha_file"/>
	      <a href="javascript:affichage_popup ('help_alpha.html', 'Alphabet')"><img style="padding:0;border:none;vertical-align:middle" src="./images/help.gif" alt="help" /></a></span>
<br />
		<!--<label>Enter your email:</label><input type="text" name="email"  onblur="checkFilled(document.form.email);"/>Please be careful, as your files will be sent there!<br />
		<label>Confirm your email:</label><input type="text" name="email2"  onblur="checkFilled(document.form.email);"/>
                 -->
              </fieldset>
              <p></p>
	      <fieldset class="allvar" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000">Analysis (mandatory)</legend>
		<table style="width:100%"><tr><td><fieldset class="cadre" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000">1- P-value</legend>
			<label>Word:</label><input type="text" size="10" name="word" onblur="checkFilled(document.form.word);"/><br/>
			<label>Number of occurences:</label><input type="text" name="occurences_number" size="3" onblur="checkPositiveInteger(document.form.occurences_number);"/><br/>
			<input type="submit" value="Calculate" name="pvalue"/>
		      </fieldset>
		    </td>
		    <td><fieldset class="cadre" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000">2- Word probabilities</legend>
			<label>Word:</label><input type="text" name="word2"  size="10" onblur="checkFilled(document.form.word);"/><br/>
			<label>From in </label><input type="text" name="in" size="5" /> to out <input type="text" name="out" size="5" /><br/>
			<input type="submit" value="Calculate" name="wp"/>
		      </fieldset>
		    </td>
		    <td><fieldset class="cadre" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000">3- K-mer probabilities</legend>
			<label>K-mer length:</label><input type="text" name="length" onblur="checkFilled(document.form.word);" size="2"/><br/>
			<label>From in </label><input type="text" name="in2" size="5"/> to out <input type="text" name="out2" size="5" /><br/>
			<label>Sequence file (< 2Mb) </label><input type="file" name="sequence_file"/>
	      <a href="javascript:affichage_popup ('help_seqfile.html', 'Sequence file')"><img style="padding:0;border:none;vertical-align:middle" src="./images/help.gif" alt="help" /></a>
			<br/>
			<input type="submit" value="Calculate" name="kmer"/>
		      </fieldset>
		    </td>
		  </tr>
		</table>
		
	      </fieldset>
	    </form>   
	  </div>
	  
	</div> <!-- end of content -->
	<?php include("footer.php"); ?>
      </div> <!-- end of page-bis -->
      
    </div> <!-- end of page -->
  </body>
</html>

