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
		return $x >= 0 && $y >= 0 && isset($grid[$y]) && isset($grid[$y][$x]) && ($grid[$y][$x] == '#');
	}

	function scan_squares_from_this_pos(array $grid, int $sz, int $y, int $x)
	{
		$count = 0;

		// Count straight squares
		$n = min($sz - $y, $sz - $x);	// max number of potential squares

		for($i = 1; $i < $n; $i++) {
			$top_right_x = $x + $i;
			$top_right_y = $y;

			$bottom_right_x = $x + $i;
			$bottom_right_y = $y + $i;

			$bottom_left_x = $x;
			$bottom_left_y = $y + $i;

			if (test_square($grid, $top_right_y, $top_right_x) &&
				test_square($grid, $bottom_right_y, $bottom_right_x) &&
				test_square($grid, $bottom_left_y, $bottom_left_x)) {
				$count++;
			}
		}

		// count rotated squares
		$n = $sz - $y;
		for($i = 2; $i < $n; $i++) {

			$top_right_y = $y + 1;
			$top_right_x = $x + $i - 1;

			$bottom_right_y = $y + $i;
			$bottom_right_x = $x + $i - 2;

			$bottom_left_y = $y + $i - 1;
			$bottom_left_x = $x - 1;

			// test rotated squares
			for ($j = 1; $j < $i; $j++) {
				if ($bottom_left_x < 0) {
					break;
				}

				if (test_square($grid, $top_right_y, $top_right_x) &&
					test_square($grid, $bottom_right_y, $bottom_right_x) &&
					test_square($grid, $bottom_left_y, $bottom_left_x)) {
					$count++;
				}

				$top_right_y++;
				$top_right_x--;

				$bottom_right_x-=2;

				$bottom_left_y--;
				$bottom_left_x--;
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