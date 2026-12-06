<?php

declare(strict_types=1);

$input = preg_split("/(\n|\r\n)/", file_get_contents(dirname(__FILE__).'/input.txt'), -1);

class Sensor
{
    public readonly int $beaconDistance;

    public function __construct(
        public readonly int $col,
        public readonly int $row,
        public readonly int $beaconCol,
        public readonly int $beaconRow
    ) {
        $this->beaconDistance = abs($col - $this->beaconCol) + abs($row - $this->beaconRow);
    }
}

class Line
{
    public readonly int $length;

    public function __construct(
        public readonly int $start,
        public readonly int $end
    ) {
        $this->length = $end - $start;
    }
}

class Grid
{
    /**
     * Grid is represented as 1D array consisting of one or more scanlines
     * with starting and ending positions. All lines concatted will form the grid.
     *
     * Lines must be in the growing order and can never overlap, but 2 lines can contain void, thus
     * the start of the next line may start further away from the end of previous line.
     * @var array<Line>
     */
    public array $lines = [];
    public int $numLines = 0;
    private int $numCols;
    private int $numRows;

    public function __construct(
        private int $maxX,
        private int $maxY
    )
    {
        $this->numRows = $this->maxY + 1;
        $this->numCols = $this->maxX + 1;
    }

    public function addSensor(Sensor $sensor): void
    {
        // All sensors produce an "diamond" like shape on the grid, where each cell under the shape
        // become not-available for other beacons.
        //
        // Measure the peaks of the diamond in each direction.
        $top = [
            $sensor->col,
            $sensor->row - $sensor->beaconDistance
        ];

        $bottom = [
            $sensor->col,
            $sensor->row + $sensor->beaconDistance
        ];

        $right = [
            $sensor->col + $sensor->beaconDistance,
            $sensor->row
        ];

        $left = [
            $sensor->col - $sensor->beaconDistance,
            $sensor->row
        ];

        // Create and add occupied lines into the grid

        for ($row = max(0, $top[1]); $row <= min($this->maxY, $bottom[1]); $row++) {
            $h = $sensor->beaconDistance - abs($row - $sensor->row);
            $x1 = max($sensor->col - $h, 0);
            $x2 = min($sensor->col + $h, $this->maxX);

            if ($x1 <= $x2) {
                $absStart = ($row * $this->numCols) + $x1;
                $absEnd = ($row * $this->numCols) + $x2;

                $this->addLine(new Line($absStart, $absEnd));
                $this->numLines++;
            }
        }
    }

    private function addLine(Line $newLine): void
    {
        $n = 0;

        foreach ($this->lines as $idx => $oldLine) {
            // No intersection, but newLine must go before oldLine
            if ($newLine->end < $oldLine->start) {
                $this->lines = array_merge(
                    array_slice(
                        $this->lines,
                    0,
                        $n
                    ),
                    [$newLine],
                    array_slice(
                        $this->lines,
                        $n
                    ),
                );
                return;
            }

            $n++;

            // No intersection, keep iterating
            if ($newLine->start > $oldLine->end) {
                continue;
            }


            if (
                // Previous line contains new line
                $newLine->start >= $oldLine->start && $newLine->end <= $oldLine->end
            ) {
                return;
            } elseif (
                // New line contains previous one
                $oldLine->start >= $newLine->start  && $oldLine->end <= $newLine->end
            ) {
                unset($this->lines[$idx]);
            } elseif (
                $newLine->start < $oldLine->start
            ) {
                $this->lines[$idx] = new Line($newLine->start, $oldLine->end);
                return;
            } elseif (
                $newLine->end > $oldLine->end
            ) {
                $this->lines[$idx] = new Line($oldLine->start, $newLine->end);
                return;
            }
        }

        $this->lines[] = $newLine;
    }
}

$n = 4000000;
$n = 20;
$grid = new Grid($n, $n);

foreach ($input as $ln) {
    if (preg_match("/Sensor at x=([-0-9]+), y=([-0-9]+): closest beacon is at x=([-0-9]+), y=([-0-9]+)/", $ln, $matches)) {
        $sensor = new Sensor(
            (int)$matches[1],
            (int)$matches[2],
            (int)$matches[3],
            (int)$matches[4],
        );

        $grid->addSensor($sensor);
    } else {
        throw new Exception("Invalid line: $ln");
    }
}

$prevLine = null;
foreach ($grid->lines as $line) {
    if ($prevLine !== null) {
        if ($line->)
    }

    $prevLine = $line;
}


echo $grid->numLines . "\n";
