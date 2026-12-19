<?php
    require_once dirname(__FILE__) . DIRECTORY_SEPARATOR . "calc_min_instructions.php";

    if ($_SERVER['argc'] < 2) {
		die("Specify filename!\n");
	}

	$inputFileName = $_SERVER['argv'][1];

	// ---------------------------------------------------------------------------- //

    $barCode = implode("", file($inputFileName, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));

    echo calc_min_instructions($barCode) . "\n";
?>