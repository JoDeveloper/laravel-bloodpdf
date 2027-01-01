<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F112 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l9 = 0.0;
$l9 = 0.0;
do {
do {
do {
do {
do {
do {
$t0 = (($l0 & 255) + 4294967294) & 0xFFFFFFFF;
if ($t0 === 0) { break 4; } elseif ($t0 === 1) { break 3; } elseif ($t0 === 2) { break 6; } elseif ($t0 === 3) { break 5; } elseif ($t0 === 4) { break 2; } elseif ($t0 === 5) { break 1; } else { break 6; }
} while (false);
$l9 = ((\floor((((__fdiv(($l5 * (1.3333333333333333)), (3.0))) + (1.0)) * (64.0)))) * (-0.015625)) * (0.75);
break 5;
} while (false);
$l9 = ((\floor((((($l5 * (1.3333333333333333)) * (0.2)) + (1.0)) * (64.0)))) * (0.015625)) * (0.75);
break 4;
} while (false);
$l9 = (($l2 - $l3) - $l8) * (0.5);
break 3;
} while (false);
$l9 = $l2 - $l6;
break 2;
} while (false);
$l9 = $l7 - $l3;
} while (false);
do {
$t1 = __loadI328U($l1 + 16);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = F255::run($l1, $l4);
$l9 = $l9 - $t3;
} while (false);
return $l9;
}
}
