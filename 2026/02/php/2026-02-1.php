<?php
    require_once dirname(__FILE__) . DIRECTORY_SEPARATOR . 'calc_distance.php';

	if ($_SERVER['argc'] < 2) {
		die("Specify filename!\n");
	}

	$inputFileName = $_SERVER['argv'][1];

	// ---------------------------------------------------------------------------- //

    $program = file_get_contents($inputFileName);

    $distance = calc_distance($program);

    echo $distance . "\n";
?>