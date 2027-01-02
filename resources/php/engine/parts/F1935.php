<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1935 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l2 = 0;
$l3 = 0;
$t0 = ($l0 + 4294965726) & 0xFFFFFFFF;
if ($t0 === 0) { goto B9; } elseif ($t0 === 1) { goto B8; } elseif ($t0 === 2) { goto B4; } elseif ($t0 === 3) { goto B7; } elseif ($t0 === 4) { goto B4; } elseif ($t0 === 5) { goto B6; } else { goto B4; }
B9:
$l3 = ($l1 & 1) ? 280332515409920 : 280328220442624;
goto B5;
B8:
$l3 = ($l1 & 1) ? 280341105344512 : 280336810377216;
goto B5;
B7:
$l3 = ($l1 & 1) ? 280349695279104 : 280345400311808;
goto B5;
B6:
$l3 = ($l1 & 1) ? 280358285213696 : 280353990246400;
B5:
$l2 = 1;
B4:
return $l3 | $l2;
}
}
