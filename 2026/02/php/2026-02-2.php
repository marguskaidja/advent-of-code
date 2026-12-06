<?php
    require_once dirname(__FILE__) . DIRECTORY_SEPARATOR . 'calc_distance.php';

	if ($_SERVER['argc'] < 2) {
		die("Specify filename!\n");
	}

	$inputFileName = $_SERVER['argv'][1];

	// ---------------------------------------------------------------------------- //

    $program = file_get_contents($inputFileName);

	// Count the occurence of each code
    $codeOccurences = [
        'r' => 0,
        'v' => 0,
        'b' => 0,
        'g' => 0,
        'y' => 0,
        'o' => 0
    ];

    for ($c = 0; $c < strlen($program); $c++) {
        $ch = $program[$c];
        $codeOccurences[$ch]++;
    }

    // rearrange program
    $newProgram = '';
    foreach($codeOccurences as $code => $occurence) {
		$newProgram .= str_repeat($code, $occurence);
	}

    $distance = calc_distance($newProgram);

    echo $distance . "\n";
?>