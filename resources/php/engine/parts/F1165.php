<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1165 {
public static function run($l0, $l1, $l2, $l3) {
if (((($l2 & 1) === 0))) { goto B1; }
$l2 = 0;
$t1 = $l1 & 255;
if ($t1 === 0) { goto B1; } elseif ($t1 === 1) { goto B0; } elseif ($t1 === 2) { goto B9; } elseif ($t1 === 3) { goto B8; } elseif ($t1 === 4) { goto B7; } elseif ($t1 === 5) { goto B6; } elseif ($t1 === 6) { goto B5; } else { goto B1; }
B9:
$l2 = 4;
goto B0;
B8:
$l2 = 1;
goto B0;
B7:
$l2 = 2;
goto B0;
B6:
$l2 = 5;
goto B0;
B5:
$l2 = 3;
goto B0;
B1:
$l2 = $l0;
B0:
return (F1053::run($l2, $l3));
}
}
