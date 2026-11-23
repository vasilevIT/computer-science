<?php
declare(strict_types=1);
require __DIR__ . '/maze.php';
function check(bool $ok, string $label): void {
    if (!$ok) throw new RuntimeException('FAIL: ' . $label);
}
function validPath(array $maze, array $path, bool $reached): void {
    check($path !== [] && $path[0] === $maze['start'], 'path starts at S');
    foreach ($path as $i=>$p) {
        check(canMove($maze['grid'], $p), 'walkable');
        if ($i>0) check(abs($p[0]-$path[$i-1][0])+abs($p[1]-$path[$i-1][1])===1, 'adjacent step');
    }
    if ($reached) check(end($path) === $maze['goal'], 'path ends at G');
}
$expected=['corridor'=>4,'dead_end'=>8,'no_path'=>null,'open_room'=>4,'boundary'=>2];
foreach (examples() as $name=>$lines) {
    $m=parseMaze($lines);$b=bfs($m);$r=rightHand($m);
    check($b['moves']===$expected[$name], $name.' shortest distance');
    check($b['processed']<=count($lines)*strlen($lines[0]), 'BFS visits once');
    if ($b['status']==='found') validPath($m,$b['path'],true);
    validPath($m,$r['path'],$r['status']==='found');
    check($r['processed']<=4*count($lines)*strlen($lines[0]), 'finite wall states');
    if ($name==='open_room') check($r['status']==='cycle','wall rule can miss reachable interior goal');
    if ($name==='no_path') check($r['status']==='trapped','isolated start');
}
foreach ([[],['S'],['SSG'],['SG','...'],['S?G']] as $bad) {
    $thrown=false;try {parseMaze($bad);} catch(InvalidArgumentException $e){$thrown=true;}
    check($thrown,'invalid input rejected');
}
check(turn(0,-1)===3 && turn(3,1)===0,'rotation wrap');
// A one-row family checks varying size and boundary conditions, including no outer walls.
for($n=2;$n<=80;$n++) {
    $m=parseMaze(['S'.str_repeat('.',$n-2).'G']);
    check(bfs($m)['moves']===$n-1,'corridor family');
    check(rightHand($m)['moves']===$n-1,'wall family');
}
echo "PASS: 5 map scenarios, 5 invalid inputs, rotations, 79 corridor sizes\n";
