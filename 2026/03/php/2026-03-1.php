<?php
	if ($_SERVER['argc'] < 2) {
		die("Specify filename!\n");
	}

	$inputFileName = $_SERVER['argv'][1];

	// ---------------------------------------------------------------------------- //

    $grid = file($inputFileName, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	$sz = strlen($grid[0]);

	function test_square(array $grid, int $y, int $x)
	{
		return ($grid[$y][$x] == '#');
	}

	function scan_squares_from_this_pos(array $grid, int $sz, int $y, int $x)
	{
		$n = min($sz - $y, $sz - $x);

		$count = 0;

		for($i = 1; $i < $n; $i++) {
			if (test_square($grid, $y, $x + $i) &&
				test_square($grid, $y + $i, $x + $i) &&
				test_square($grid, $y + $i, $x)) {
				$count++;
			}
		}
		return $count;
	}

	$count = 0;

	foreach ($grid as $y => $line) {
		for ($x = 0; $x < $sz; $x++) {
			if (test_square($grid, $y, $x)) {
				$count += scan_squares_from_this_pos($grid, $sz, $y, $x);
			}
		}
	}

	echo $count . "\n";
?>