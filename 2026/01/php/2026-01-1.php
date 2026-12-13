<?php

	if ($_SERVER['argc'] < 2) {
		die("Specify filename!\n");
	}

	$inputFileName = $_SERVER['argv'][1];

	// ---------------------------------------------------------------------------- //

	$inputLines = file($inputFileName);

	$counts = [];

	foreach ($inputLines as $ln) {
		$num = (int)trim($ln);

		$counts[$num] = !isset($counts[$num]) ? 1 : $counts[$num]+1;
	}

	arsort($counts);
	$counts = array_keys($counts);

	if (count($counts) < 3) {
		throw new Exception("less than 3 ID's in total");
	}

	$result = $counts[0] * $counts[1] * $counts[2];
	
	echo $result . "\n";
?>