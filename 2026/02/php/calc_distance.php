<?php
    $waypointDistances = [
        'r' => 0,
        'o' => 1,
        'y' => 2, 
        'g' => 3,
        'b' => 4,
        'v' => 5
    ];

    function calc_distance (string $program)
    {
        global $waypointDistances;

        $distance = 0;
        $curWaypoint = 'r';
        $oldCodeDistance = $waypointDistances[$curWaypoint];

        for ($i =0 ; $i < strlen($program); $i++) {
            $code = $program[$i];

            if (!isset($waypointDistances[$code])) {
                die("Invalid waypoint '$code' in program!\n");
            }

            $newCodeDistance = $waypointDistances[$code];
            $segment = ($newCodeDistance - $oldCodeDistance);

            if ($segment < 0) {
                $segment = count($waypointDistances) + $segment;
            } elseif ($segment == 0) {
                $segment = count($waypointDistances);
            }

            $distance += $segment;
            $oldCodeDistance = $newCodeDistance;
        }

        return $distance;
    }
?>