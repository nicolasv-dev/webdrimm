<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  <head>    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
    <script type="text/javascript" charset="utf8" src="./jQuery/jquery.js"></script>
    <script type = "text/javascript" src = "./form_check.js"></script>
    <link rel="stylesheet" type="text/css" href="./Template/css/style.css"/>
    <link rel="stylesheet" type="text/css" href="./Template/css/style_blue.css"/>
    <title>DRIMM</title>
   <SCRIPT LANGUAGE="JavaScript">
     function affichage_popup(nom_de_la_page, nom_interne_de_la_fenetre) {
window.open (nom_de_la_page, nom_interne_de_la_fenetre, config="width=400, height=400, toolbar=no, menubar=no, scrollbars=no, resizable=no, location=no, directories=no, status=no") }
   </SCRIPT> 
    <script type="text/javascript">
      $(document).ready(function() {
       document.getElementById('Poly').checked=true;
       document.getElementById('dna').selected=true;
      });
    </script>
  </head>
  <body onload="document.getElementById('alphabet').selected='selected')">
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
	  <form action="command_line.php" method="post"  onsubmit="return controlForm(document.form);" enctype="multipart/form-data">

	    <fieldset class="allvar" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000"><b>Model construction (mandatory)</b></legend>
	      To compute the Markov model from a sequence, you'll have to enter parameters in the form below. You also have the option of directly using an existing model to calculate statistics on <a href="/drimm/analysis.php">this page.</a><br/>
	      
	      <label>Alphabet</label><select name="alphabet" id="alphabet" onChange="if (document.getElementById('alphabet').value=='Other') document.getElementById('alpha').style.visibility='visible'; else document.getElementById('alpha').style.visibility='hidden';">
		<option value="DNA" selected="selected" id="dna">DNA</option>
		<option value="RNA">RNA</option>
		<option value="Protein">Protein</option>
		<option value="Other">Other</option>
	      </select><span id="alpha" style="visibility:hidden"> or input your own alphabet <input type="file" name="alpha_file" id="alpha_file"/>
	      <a href="javascript:affichage_popup ('help_alpha.html', 'Alphabet')"><img style="padding:0;border:none;vertical-align:middle" src="./images/help.gif" alt="help" /></a>
 </span>
	      <br/>
	      <div style="textalign:center">
		<table style="margin:auto">
		  <tr><td style="padding:10px;border:solid black 1px;border-radius:3px">
		      <b>Input parameters</b>
	      <a href="javascript:affichage_popup ('help_seqfile.html', 'Sequence file')"><img style="padding:0;border:none;vertical-align:middle" src="./images/help.gif" alt="help" /></a>
		      <br/><br/>
		      <input type="radio" name="estimation_method" checked="checked" value="-Poly" id="Poly" onchange="if (document.getElementById('SpM').checked) document.getElementById('seg').style.visibility='visible'; else document.getElementById('seg').style.visibility='hidden';"/>Poly
		      <input type="radio" name="estimation_method" value="-PolyM" id="PolyM" onchange="if (document.getElementById('SpM').checked) document.getElementById('seg').style.visibility='visible'; else document.getElementById('seg').style.visibility='hidden';"/>PolyM
		      <input type="radio" name="estimation_method" value="-SpM" id="SpM" onchange="if (document.getElementById('SpM').checked) document.getElementById('seg').style.visibility='visible'; else document.getElementById('seg').style.visibility='hidden';"/>SpM<br/>
		      <label>Sequence(s) file</label><input type="file" value="" name="sequence_file" id="input_file" /><button type="button" style="background:transparent;border:none;margin:0;padding:0" onclick="document.getElementById('input_file').value=null;"><img src="./images/croixrouge.png" style="vertical-align:middle;width:20px;border:none;margin:0;padding:0" alt="reset" /></button>
<br/>
		      <label>Compute</label>
		      <select name="model_type" id="model_type" >
			<option value="-s" id="s" selected="selected">One model per sequence</option>
			<option value="-sm" id="sm">A mean of all the models</option>
			<option value="-ss" id="ss">A model on all sequences</option>
			<!--<option value="cf" id="cf" onselect="GereControleInverse('cf', 'order', '1');">Model file</option>-->
		      </select>
		      <div><label>Order</label><input type="text" size="2" id="order" name="order" value=""/>
		<label>Degree</label><input type="text" size="2" id="degree" name="degree" value=""/>
		<br /><label>Model size (optional)</label><input type="text" size="10" id="size" name="size" value=""/>
			 </div>
		      <div id="seg" style="visibility:hidden"><label>Number of segments</label><input type="text" size="1" id="segments" name="segments" value=""/></div>
		    </td><td style="padding:50px">or</td><td style="padding:10px;vertical-align:top;border:solid black 1px;border-radius:3px">
		      <b>Input a model file</b>
	      <a href="javascript:affichage_popup ('help_modelfile.html', 'Model file')"><img style="padding:0;border:none;vertical-align:middle" src="./images/help.gif" alt="help" /></a>
		      <br/><br/>
		      <input type="file" name="config_file" value="" id="config_file"/><button type="button" style="background:transparent;border:none;margin:0;padding:0" onclick="document.getElementById('config_file').value=null;"><img src="./images/croixrouge.png" style="vertical-align:middle;width:20px;border:none;margin:0;padding:0" alt="reset" /></button><br/>
		  </td></tr>
		</table>
	      </div>
<!--
	      <label>Basename for output files:</label><input type="text" name="output_basename" id="output_basename" /><br/>
	      <input type="checkbox" name="nv" value="-nv"/><label>Non-verbose mode</label><br/>
	      <label>Enter your email:</label><input type="text" id="email" name="email" /> Please be careful, as your files will be sent there!<br/>
	      <label>Confirm your email:</label><input type="text" id="email2" name="email2" />	   
-->
	    </fieldset>
	    <fieldset class="allvar" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000"><b>Model characteristics (optional)</b></legend>
	      <!--
		  <label>Log-likelihood on estimated sequences</label><input type="checkbox" name="L" value="L"><br/>
		    <label>AIC on estimated sequences</label><input type="checkbox" name="AIC" value="AIC"><br/>
		      <label>BIC on estimated sequences</label><input type="checkbox" name="BIC" value="BIC"><br/>
			-->
	      
	      <input type="checkbox" name="l" id="l" value="l"/><label>Log-likelihood on sequence file</label><input type="file" name="l_file" id="l_file"/><span id="l_file_name"></span><button type="button" style="background:transparent;border:none;margin:0;padding:0" onclick="document.getElementById('l_file').value=null;"><img src="./images/croixrouge.png" style="vertical-align:middle;width:20px;border:none;margin:0;padding:0" alt="reset" /></button><br/>
	      <input type="checkbox" name="aic" id="aic" value="aic"/><label>AIC on sequence file</label><input type="file" name="aic_file" id="aic_file"/><button type="button" style="background:transparent;border:none;margin:0;padding:0" onclick="document.getElementById('aic_file').value=null;"><img src="./images/croixrouge.png" style="vertical-align:middle;width:20px;border:none;margin:0;padding:0" alt="reset" /></button><br/>
	      <input type="checkbox" name="bic" id="bic" value="bic"/><label>BIC on sequence file</label><input type="file" name="bic_file" id="bic_file"/><button type="button" style="background:transparent;border:none;margin:0;padding:0" onclick="document.getElementById('bic_file').value=null;"><img src="./images/croixrouge.png" style="vertical-align:middle;width:20px;border:none;margin:0;padding:0" alt="reset" /></button><br/>
	      <hr/>
	      <input type="checkbox" name="law" value="-law" id="law"/><label>Stationary law on whole sequence</label><br/>
	      <input type="checkbox" name="slaw" value="-slaw" id="slaw"/>Stationary law from in <input type="text" name="slaw_in" value="" id="slaw_in" size="1"/> to out <input type="text" value="" name="slaw_out" id="slaw_out" size="1" /><br/>
	      <input type="checkbox" name="dist" value="-dist" id="dist"/><label>Distributions on whole sequence</label><br/>
	      <input type="checkbox" name="sdist" value="-sdist" id="sdist"/><label>Distributions from in </label><input type="text" id="sdist_in" value="" name="sdist_in" size="1"  /> to out <input type="text" name="sdist_out" value="" id="sdist_out"size="1" /><br/>
	      <input type="checkbox" name="pi" value="-pi"/><label>Probability matrices</label><br/>
	      <hr/>
	      <input type="checkbox" name="R" value="-R" id="R"/><label>Reliability from in </label><input type="text" id="R_in" value="" name="R_in" size="1"  /> to out <input type="text" name="R_out" value="" id="R_out" size="1" /> and <input type="text" name="R_ws" value="" id="R_ws" size="1" /> working states<br/>
	      <input type="checkbox" name="A" value="-A" id="A"/><label>Availability from in </label><input type="text" id="A_in" value="" name="A_in" size="1"  /> to out <input type="text" name="A_out" value="" id="A_out" size="1" /> and <input type="text" name="A_ws" value="" id="A_ws" size="1" /> working states<br/>
	      <input type="checkbox" name="M" value="-M" id="M"/><label>Maintainability from in </label><input type="text" id="M_in" value="" name="M_in" size="1"  /> to out <input type="text" name="M_out" value="" id="M_out" size="1" /> and <input type="text" name="M_ws" value="" id="M_ws" size="1" /> working states<br/>
	      <input type="checkbox" name="lb" value="-lb" id="lb"/><label>BMP-failure rate from in </label><input type="text" id="lb_in" value="" name="lb_in" size="1"  /> to out <input type="text" name="lb_out" value="" id="lb_out" size="1" /> and <input type="text" name="lb_ws" value="" id="lb_ws" size="1" /> working states<br/>
	      <input type="checkbox" name="r" value="-r" id="r"/><label>RG-failure rate from in </label><input type="text" id="r_in" value="" name="r_in" size="1"  /> to out <input type="text" name="r_out" value="" id="r_out" size="1" /> and <input type="text" name="r_ws" value="" id="r_ws" size="1" /> working states<br/>
	    </fieldset>
	    <fieldset class="allvar" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000"><b>Simulation (optional)</b></legend>
	      <input type="checkbox" name="simu" value="-simu" id="simu"/><label>Simulate </label><input type="text" name="nbsimu" id="nbsimu" value="1" size="1"><label> sequence(s)</label><br/>
	    </fieldset>
	    <div style="text-align:center">
	      <input type="submit" value="Calculate"/><br/>
	    </div>
	  </form>	  
	  <br/>
	</div> <!-- end of content -->	
<?php include("footer.php"); ?>
      </div> <!-- end of page-bis -->      
    </div> <!-- end of page -->
  </body>
</html>
