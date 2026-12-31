<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1549 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
$l7 = 0;
$l8 = 0.0;
$l7 = $l3 & 1;
$l3 = $l1 & 1;
$l8 = ($l3) ? (($l3) ? (($l7) ? (0.0) : $l2) : $l2) : $l0;
do {
$t0 = $l3;
if ($t0) { break 1; }
$t1 = $l7;
if ($t1) { break 1; }
$t2 = F21::run($l0, 360.0);
$l0 = $t2;
$t3 = F21::run($l2, 360.0);
$l2 = $t3;
$l2 = (($l2 < (0.0))) ? ($l2 + (360.0)) : $l2;
$l0 = (($l0 < (0.0))) ? ($l0 + (360.0)) : $l0;
$l8 = $l2 - $l0;
do {
do {
do {
do {
do {
$t4 = $l6 & 255;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 3; } elseif ($t4 === 3) { break 4; } else { break 5; }
} while (false);
do {
$t5 = (((int)(($l8 > (180.0)))) === 0);
if ($t5) { break 1; }
$l0 = $l0 + (360.0);
break 5;
} while (false);
$l2 = (($l8 < (-180.0))) ? ($l2 + (360.0)) : $l2;
break 4;
} while (false);
do {
do {
$t6 = (((int)(($l8 > (0.0)))) === 0);
if ($t6) { break 1; }
$t7 = ($l8 < (180.0));
if ($t7) { break 2; }
} while (false);
$l2 = (($l8 > (-180.0))) ? ((($l8 <= (0.0))) ? ($l2 + (360.0)) : $l2) : $l2;
break 4;
} while (false);
$l0 = $l0 + (360.0);
break 3;
} while (false);
$l2 = (($l2 < $l0)) ? ($l2 + (360.0)) : $l2;
break 2;
} while (false);
$l0 = (($l0 < $l2)) ? ($l0 + (360.0)) : $l0;
} while (false);
$t8 = F21::run(($l5 * $l2) + ($l4 * $l0), 360.0);
$l2 = $t8;
$l8 = (($l2 < (0.0))) ? ($l2 + (360.0)) : $l2;
} while (false);
return $l8;
}
}
