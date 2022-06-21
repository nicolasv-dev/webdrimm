	  <ul id='menu'>
            <li>
              <a <?php if ($_SERVER['PHP_SELF']=="/WebDRIMM/model.php") echo "class='red'"; ?> href="model.php">Model</a>
            </li>
            <li>
              <a <?php if ($_SERVER['PHP_SELF']=="/WebDRIMM/analysis.php") echo "class='red'"; ?> href="analysis.php">Analysis</a>
            </li>
            <li>
              <a <?php if ($_SERVER['PHP_SELF']=="/WebDRIMM/help.php") echo "class='red'"; ?> href="help.php">Help</a>
            </li>
            <li>
              <a <?php if ($_SERVER['PHP_SELF']=="/WebDRIMM/download.php" or $_SERVER['PHP_SELF']=="/WebDRIMM/help_probalength.php" or $_SERVER['PHP_SELF']=="/WebDRIMM/help_drimm.php" or $_SERVER['PHP_SELF']=="/WebDRIMM/help_probaword.php" or $_SERVER['PHP_SELF']=="/WebDRIMM/help_pvaluedmm.php") echo "class='red'"; ?> href="download.php">Download</a>
            </li>
	  </ul>
