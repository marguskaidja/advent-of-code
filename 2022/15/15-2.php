<?php

declare(strict_types=1);

$input = preg_split("/(\n|\r\n)/", file_get_contents(dirname(__FILE__).'/input.txt'), -1);

$sensorsBeacons = [];
$differentX = [];
$differentY = [];

abstract class Device
{
    public readonly int $mateDistance;

    public function __construct(
        public readonly int $col,
        public readonly int $row,
        public readonly int $mateCol,
        public readonly int $mateRow
    ) {
        $this->mateDistance = abs($col - $this->mateCol) + abs($row - $this->mateRow);
    }
}

class Sensor extends Device {}
class Beacon extends Device {}

class Intersection
{
    public readonly int $length;

    public function __construct(
        public readonly int $start,
        public readonly int $end,
        public readonly int $rowOrCol
    ) {
        $this->length = $end - $start;
    }
}

class Grid
{
    public array $grid = [];
    private array $colIntersections = [];
    private array $rowIntersections = [];

    private ?int $minCol = null;
    private ?int $maxCol = null;
    private ?int $minRow = null;
    private ?int $maxRow = null;

    public function addDevice(Device $device): void
    {
        $this->grid[$device->row][$device->col] = $device;

        if ($this->minCol === null || $device->col < $this->minCol) {
            $this->minCol = $device->col;
        }

        if ($this->minRow === null || $device->row < $this->minRow) {
            $this->minRow = $device->row;
        }

        if ($this->maxCol === null || $device->col > $this->maxCol) {
            $this->maxCol = $device->col;
        }

        if ($this->maxRow === null || $device->row > $this->maxRow) {
            $this->maxRow = $device->row;
        }
    }

    public function addColIntersection(Intersection $new): void
    {
        $this->addIntersection($new, $this->colIntersections);
    }

    public function addRowIntersection(Intersection $new): void
    {
        $this->addIntersection($new, $this->rowIntersections);
    }

    /** @param array<Intersection> $intersections */
    private function addIntersection(Intersection $new, array & $intersections): void
    {
        foreach ($intersections as $idx => $prev) {
            // New intersection is the same or inside of an previous one, discard it.
            if ($prev->start <= $new->start && $prev->end >= $new->end) {
                return;
            }

            if ($prev->start >= $new->start && $prev->end <= $new->end) {
                // Previous intersection is inside of the new one, replace it.
                unset($intersections[$idx]);

                $this->addIntersection($new, $intersections);

                return;
            }

            if ($prev->end < $new->start || $new->end < $prev->start) {
                // Previous and new intersection wont intersect at all, continue iterating
                continue;
            }

            // Merge intersections
            unset($intersections[$idx]);
            $this->addIntersection(new Intersection(
                min($prev->start, $new->start),
                max($prev->end, $new->end),
                $new->rowOrCol
            ), $intersections);
            return;
        }

        $intersections[] = $new;
    }

    public function minCol(): int
    {
        return $this->minCol;
    }

    public function maxCol(): int
    {
        return $this->maxCol;
    }

    public function minRow(): int
    {
        return $this->minRow;
    }

    public function maxRow(): int
    {
        return $this->maxRow;
    }

    public function sortRowsAndCols(): void
    {
        foreach($this->grid as $row => $cols) {
            ksort($this->grid[$row]);
        }

        ksort($this->grid);
    }

    /** @return array<Intersection> */
    public function getColIntersections(): array
    {
        return $this->colIntersections;
    }

    /** @return array<Intersection> */
    public function getRowIntersections(): array
    {
        return $this->rowIntersections;
    }
}

$grid = new Grid;
$sensors = [];
foreach ($input as $ln) {
    if (preg_match("/Sensor at x=([-0-9]+), y=([-0-9]+): closest beacon is at x=([-0-9]+), y=([-0-9]+)/", $ln, $matches)) {
        $sensor = new Sensor(
            (int)$matches[1],
            (int)$matches[2],
            (int)$matches[3],
            (int)$matches[4],
        );

        $beacon = new Beacon(
            (int)$matches[3],
            (int)$matches[4],
            (int)$matches[1],
            (int)$matches[2],
        );

        $sensors[] = $sensor;

        $grid->addDevice($sensor);
        $grid->addDevice($beacon);
    } else {
        throw new Exception("Invalid line: $ln");
    }
}

//$grid->sortRowsAndCols();

$minCheckCol = 0;
//$maxCheckCol = 20;
$maxCheckCol = 4000000;
$minCheckRow = 0;
$maxCheckRow = $maxCheckCol;

foreach ($sensors as $sensor) {
    $intersection = null;

    $top = [
        $sensor->col,
        $sensor->row - $sensor->mateDistance
    ];

    $bottom = [
        $sensor->col,
        $sensor->row + $sensor->mateDistance
    ];

    $right = [
        $sensor->col + $sensor->mateDistance,
        $sensor->row
    ];

    $left = [
        $sensor->col - $sensor->mateDistance,
        $sensor->row
    ];

    //echo "Sensor:" . var_export($sensor, true) . "\n";
    for ($checkRow = max($top[1], $minCheckRow); $checkRow < min($bottom[1], $maxCheckRow); $checkRow++) {
        //echo "Checkrow: $checkRow\n";

        $h = $sensor->mateDistance - abs($checkRow - $sensor->row);

        $intersection = new Intersection(
            $sensor->col-$h,
            $sensor->col+$h,
            $checkRow
        );

        $grid->addColIntersection($intersection);
    }

    for ($checkCol = max($left[0], $minCheckCol); $checkCol < min($right[0], $maxCheckCol); $checkCol++) {
        //echo "Checkcol: $checkCol\n";

        $h = $sensor->mateDistance - abs($checkCol - $sensor->col);

        $intersection = new Intersection(
            $sensor->row-$h,
            $sensor->row+$h,
            $checkCol
        );

        $grid->addRowIntersection($intersection);

    }

    /*
    if ($checkRow >= $top[1]  && $checkRow <= $bottom[1]) {
        $h = $sensor->mateDistance - abs($checkRow - $sensor->row);

        $intersection = new Intersection(
            $sensor->col-$h,
            $sensor->col+$h,
            $checkRow
        );

        $grid->addColIntersection($intersection);
    }*/

    //echo "sensor x={$sensor->col} y={$sensor->row} mateDistance={$sensor->mateDistance} intersection=" .var_export($intersection, true) . "\n";

}

$numPositions = 0;
foreach($grid->getColIntersections() as $intersection) {
    $numPositions += $intersection->length;
    //echo "Intersection: " . var_export($intersection, true);
}

echo "num positions: " . $numPositions . "\n";