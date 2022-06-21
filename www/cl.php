<?php session_start();
  $cmd = "../../bin/DRIMM ";
  //if (isset($_POST["output_basename"])) {
    $id = time().rand();
    $dir = "./outputs/".$id;
    mkdir($dir);
    $old = umask(0);
    chmod($dir, 0777);
    umask($old);
    mkdir($dir."/files");
    chdir($dir);
    //$cmd .= " -out ".$_POST["output_basename"];
    $cmd .= " -out drimm";
  //}
  if (isset($_FILES["config_file"]) && !empty($_FILES["config_file"]["name"])) {
    $cf = 1;
      if (isset($_POST["alphabet"]) && $_POST["alphabet"] != "Other") $cmd .= " -a ../../files/".$_POST["alphabet"].".alpha";
      else if (isset($_POST["alph_file"]) && !empty($_POST["alph_file"])) $cmd .= " -a ./files/".$_POST["alpha_file"]; 
      else $cmd .= " -a dna.alpha";
    move_uploaded_file($_FILES["config_file"]["tmp_name"], "./files/".$_FILES["config_file"]["name"]);
    //$cmd .= " -cf ".$_POST["config_file"]["name"];
    $cmd .= " -cf ./files/".$_FILES["config_file"]["name"];
  } else {
      $cf = 0;
      if (isset($_POST["alphabet"]) && $_POST["alphabet"] != "Other") $cmd .= " -a ../../files/".$_POST["alphabet"].".alpha";
      else if (isset($_POST["alph_file"]) && !empty($_POST["alph_file"])) $cmd .= " -a ./files/".$_POST["alpha_file"]; 
      else $cmd .= " -a dna.alpha";
      if (isset($_POST["estimation_method"])) $cmd .= " ".$_POST["estimation_method"];
      if (isset($_POST["model_type"])) $cmd .= " ".$_POST["model_type"];
      if (isset($_FILES["sequence_file"]) && !empty($_FILES["sequence_file"]["name"])) {
        move_uploaded_file($_FILES["sequence_file"]["tmp_name"], "./files/".$_FILES["sequence_file"]["name"]);
        $cmd .= " ./files/".$_FILES["sequence_file"]["name"];
       }
      if (isset($_POST["order"])) $cmd .= " -order ".$_POST["order"];
      if (isset($_POST["degree"])) $cmd .= " -deg ".$_POST["degree"];
      if (isset($_POST["size"]) && !empty($_POST["size"])) $cmd .= " -n ".$_POST["size"];
      if (isset($_POST["segments"]) && !empty($_POST["segments"]) && $_POST["estimation_method"] == "-SpM") $cmd .= " -N ".$_POST["segments"];
  }
  if (isset($_POST["nv"])) $cmd .= " ".$_POST["nv"];
  if (isset($_POST["email"])) $email = $_POST["email"];
  if (isset($_POST["email2"])) $email2 = $_POST["email2"];
  if (isset($_POST["l"])) {
    if ($cf) {
      if (isset($_FILES["l_file"]) && !empty($_FILES["l_file"]["name"])){
        move_uploaded_file($_FILES["l_file"]["tmp_name"], "./files/".$_FILES["l_file"]["name"]);
        $cmd .= " -l ./files/".$_FILES["l_file"]["name"]; 
      }
    } else { 
      if (isset($_FILES["l_file"]) && !empty($_FILES["l_file"]["name"])) {
        move_uploaded_file($_FILES["l_file"]["tmp_name"], "./files/".$_FILES["l_file"]["name"]);
         $cmd .= " -l ./files/".$_FILES["l_file"]["name"]; 
      }
         else $cmd .= " -L";  
    }
  }
  if (isset($_POST["aic"])) {
    if ($cf) {
      if (isset($_FILES["aic_file"]) && !empty($_FILES["aic_file"]["name"])){
        move_uploaded_file($_FILES["l_file"]["tmp_name"], "./files/".$_FILES["l_file"]["name"]);
        $cmd .= " -aic ./files/".$_FILES["aic_file"]["name"]; 
      }
      else $cmd .= " -AIC";
    } else { 
      if (isset($_FILES["aic_file"]) && !empty($_FILES["aic_file"]["name"])) {
        move_uploaded_file($_FILES["aic_file"]["tmp_name"], "./files/".$_FILES["aic_file"]["name"]);
           $cmd .= " -aic ./files/".$_FILES["aic_file"]["name"]; 
      }
           else $cmd .= " -AIC";  
    }
  }
  if (isset($_POST["bic"])) {
    if ($cf) {
      if (isset($_FILES["bic_file"]) && !empty($_FILES["bic_file"]["name"])) {
        move_uploaded_file($_FILES["l_file"]["tmp_name"], "./files/".$_FILES["l_file"]["name"]);
        $cmd .= " -bic ./files/".$_FILES["bic_file"]["name"]; 
      }
      else $cmd .= " -BIC";
    } else { 
      if (isset($_FILES["bic_file"]) && !empty($_FILES["bic_file"]["name"])) {
        move_uploaded_file($_FILES["bic_file"]["tmp_name"], "./files/".$_FILES["bic_file"]["name"]);
           $cmd .= " -bic ./files/".$_FILES["bic_file"]["name"]; 
      }
           else $cmd .= " -BIC";  
    }
  }
  if (isset($_POST["law"])) $cmd .= " ".$_POST["law"];
  if (isset($_POST["slaw"]) && !empty($_POST["slaw_in"]) && !empty($_POST["slaw_out"]))
    $cmd .= " ".$_POST["slaw"]." ".$_POST["slaw_in"]." ".$_POST["slaw_out"];
  if (isset($_POST["dist"])) $cmd .= " ".$_POST["dist"];
  if (isset($_POST["sdist"]) && !empty($_POST["sdist_in"]) && !empty($_POST["sdist_out"]))
    $cmd .= " ".$_POST["sdist"]." ".$_POST["sdist_in"]." ".$_POST["sdist_out"];
  if (isset($_POST["pi"])) $cmd .= " ".$_POST["pi"];
  if (isset($_POST["R"])) $cmd .= " -R ".$_POST["R_ws"]." ".$_POST["R_in"]." ".$_POST["R_out"];
  if (isset($_POST["A"])) $cmd .= " -A ".$_POST["A_ws"]." ".$_POST["A_in"]." ".$_POST["A_out"];
  if (isset($_POST["M"])) $cmd .= " -M ".$_POST["M_ws"]." ".$_POST["M_in"]." ".$_POST["M_out"];
  if (isset($_POST["lb"])) $cmd .= " -lb ".$_POST["lb_ws"]." ".$_POST["lb_in"]." ".$_POST["lb_out"];
  if (isset($_POST["r"])) $cmd .= " -r ".$_POST["r_ws"]." ".$_POST["r_in"]." ".$_POST["r_out"];
  if (isset($_POST["simu"]) && !empty($_POST["nbsimu"])) $cmd .= " ".$_POST["simu"]." ".$_POST["nbsimu"];
    unset($sortie); 
    exec("touch .lock", $sortie);
    exec("($cmd > .out ; rm .lock) > /dev/null &", $sortie);
    header("Location:http://bioinfo.univ-rouen.fr/WebDRIMM2/waiting_zone.php?id=$id");
/*   
    if ($dh = opendir(".")) {
        while (($file = readdir($dh)) !== false) {
            if ($file[0] != '.' && !is_dir($file)) {
              echo "<a href='$dir/$file'>$file</a><br />\n";
            }
        }
        closedir($dh);
    }
    foreach ($sortie as $ligne) {
      echo $ligne."<br/>";
    }
*/  
?>
