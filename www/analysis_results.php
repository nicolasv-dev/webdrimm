<?php session_start();?>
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
  
<fieldset class="allvar" style="border-color:#ff0000;border-radius:3px"><legend style="color:white;background-color:#ff0000">Results</legend>
<?php
  //if (isset($_POST["output_basename"])) {
    $id = time().rand();
    $dir = "./outputs/".$id;
    mkdir($dir);
    $old = umask(0);
    chmod($dir, 0755);
    umask($old);
    mkdir($dir."/files");
    chdir($dir);
    move_uploaded_file($_FILES["config_file"]["tmp_name"], "./files/".$_FILES["config_file"]["name"]);
    $basename = "analysis";
  $config_file = $_FILES["config_file"]["name"];
  $alpha_file = $_POST["alphabet"];
  $email = $_POST["email"];
  $email2 = $_POST["email2"];
  $cmd = $cmd2 = $cmd3 = "";
  if (isset($_POST["pvalue"])) {
    $word = $_POST["word"];
    $occ = $_POST["occurences_number"];
    $cmd = "../../bin/PVALUEdmm -w $word -c $occ -a ../../files/$alpha_file -cf ./files/$config_file";
  //} else if (isset($_POST["wp"])) {
  }
  if (isset($_POST["wp"])) {
    $word = $_POST["word2"];
    $in = $_POST["in"];
    $out = $_POST["out"];
    $cmd2 = "../../bin/PROBAword -w $word -pos $in $out -a ../../files/$alpha_file -cf ./files/$config_file";
  //} else if (isset($_POST["kmer"])) {
  }
  if (isset($_POST["kmer"])) {
    $length = $_POST["length"];
    $in = $_POST["in2"];
    $out = $_POST["out2"];
    $sequence_file = $_FILES["sequence_file"]["name"];
    move_uploaded_file($_FILES["sequence_file"]["tmp_name"], "./files/".$_FILES["sequence_file"]["name"]);
    $cmd3 = "../../bin/PROBAlength -w $length -a ../../files/$alpha_file -s ./files/$sequence_file -pos $in $out -out $basename -cf ./files/$config_file";
  }
    unset($sortie);
    exec("touch .lock", $sortie);
    exec("($cmd$cmd2$cmd3 > .out 2> .error; rm .lock) > /dev/null &", $sortie);
    header("Location:http://bioinfo.univ-rouen.fr/WebDRIMM2/waiting_zone2.php?id=$id");
    //unset($sortie);
    //exec("$cmd$cmd2$cmd3", $sortie);
/*    if ($cmd=="" && $dh = opendir(".")) {
        echo "Results are available in the following file(s):<br/><ul>";
        while (($file = readdir($dh)) !== false) {
            if ($file[0] != '.' && !is_dir($file)) {
              echo "<li><a href='$dir/$file'>$file</a></li>\n";
            }
        }
        echo "</ul>\n";
        closedir($dh);
    }
    if ($cmd != "")
      foreach ($sortie as $ligne) {
        chop($ligne);
        $ligne = split(" ",$ligne);
        echo $ligne[0]."\t".$ligne[1]."\t".$ligne[2]."\t".$ligne[3]."\t".$ligne[4]."<br/>";
        echo "Word: ".$ligne[0]."<br/>";
        echo "Nobs: ".$ligne[1]."<br/>";
        echo "Expectation: ".$ligne[2]."<br/>";
        if (floatval($ligne[1])>floatval($ligne[2])) echo "-log(P(N&gt;Nobs)): ".$ligne[3]."<br/>";
        else echo "+log(P(N&lt;Nobs)): ".$ligne[3]."<br/>";
        if (floatval($ligne[1])>floatval($ligne[2])) echo "P(N&gt;Nobs): ".$ligne[4]."<br/>";
        else echo "P(N&lt;Nobs): ".$ligne[4]."<br/>";
      }
*/
?>
</fieldset>
	  
	</div> <!-- end of content -->
	<?php include("footer.php"); ?>
      </div> <!-- end of page-bis -->
      
    </div> <!-- end of page -->
  </body>
</html>

