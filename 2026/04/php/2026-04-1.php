<?php
    require_once dirname(__FILE__) . DIRECTORY_SEPARATOR . "calc_min_instructions.php";

    if ($_SERVER['argc'] < 2) {
		die("Specify filename!\n");
	}

	$inputFileName = $_SERVER['argv'][1];

	// ---------------------------------------------------------------------------- //

    $total = 0;

    foreach (file($inputFileName, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $barCode) {
        $total += calc_min_instructions($barCode);
    }

    echo $total . "\n";
?>