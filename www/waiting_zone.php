<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  <head>    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
    <script type="text/javascript" charset="utf8" src="./jQuery/jquery.js"></script>
    <script type = "text/javascript" src = "./form_check.js"></script>
    <link rel="stylesheet" type="text/css" href="./Template/css/style.css"/>
    <link rel="stylesheet" type="text/css" href="./Template/css/style_blue.css"/>
    <title>DRIMM model output</title>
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
<?php 
  if (file_exists("./outputs/".$_GET['id']."/.lock")) {
  $url = "http://bioinfo.univ-rouen.fr/WebDRIMM2/waiting_zone.php?id=".$_GET['id']; 
?>
Waiting for results...<br />
Please reload this page after few seconds or bookmark it (<a href="<?php echo $url;?>"><?php echo $url;?></a>) and come back later.
<?php
  }
  else { 
    $dir = "./outputs/".$_GET['id'];
    if ($dh = opendir($dir)) {
        while (($file = readdir($dh)) !== false) {
            if ($file[0] != '.' && !is_dir($file)) {
              echo "<a href='$dir/$file'>$file</a><br />\n";
            }
        }
        $f = fopen("$dir/.out","r");
        while(!feof($f)) {
          echo fgets($f) . "<br>";
        }
        fclose($f);
        closedir($dh);
    }
  }
?>
	  <br/>
	</div> <!-- end of content -->	
        <?php include("footer.php"); ?>
      </div> <!-- end of page-bis -->      
    </div> <!-- end of page -->
  </body>
</html>
