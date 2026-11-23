<?php
declare(strict_types=1);
// Student starter: complete your own controller. Run: php starter.php
$map = ['#######', '#S...G#', '#######'];
$directions = [[-1,0],[0,1],[1,0],[0,-1]];
function turnRobot(int $direction, int $quarterTurns): int {
    // TODO: return a direction in 0..3, including negative rotations.
    throw new LogicException('Implement turnRobot');
}
function canStep(array $map, int $row, int $col): bool {
    // TODO: bounds check first, then wall check.
    throw new LogicException('Implement canStep');
}
function atGoal(array $position, array $goal): bool {
    return $position === $goal;
}
// TODO: find S and G, validate the map, implement a loop, record states
// [row, col, direction], print status and a trace. See the lab assignment.
echo "Starter ready. Complete the TODOs using your pseudocode.\n";
