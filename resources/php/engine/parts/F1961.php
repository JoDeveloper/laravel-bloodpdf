<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1961 {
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
do {
$t2 = F22::run($l0, 360.0);
$l8 = $t2;
$t3 = (((int)(($l8 < (0.0)))) === 0);
if ($t3) { break 1; }
$l8 = $l8 + (360.0);
$t4 = ($l8 != (360.0));
if ($t4) { break 1; }
$l8 = 0.0;
} while (false);
do {
$t5 = F22::run($l2, 360.0);
$l2 = $t5;
$t6 = (((int)(($l2 < (0.0)))) === 0);
if ($t6) { break 1; }
$l2 = $l2 + (360.0);
$t7 = ($l2 != (360.0));
if ($t7) { break 1; }
$l2 = 0.0;
} while (false);
$l0 = $l2 - $l8;
do {
do {
do {
do {
do {
$t8 = $l6 & 255;
if ($t8 === 0) { break 1; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 3; } elseif ($t8 === 3) { break 4; } else { break 5; }
} while (false);
do {
$t9 = (((int)(($l0 > (180.0)))) === 0);
if ($t9) { break 1; }
$l8 = $l8 + (360.0);
break 5;
} while (false);
$t10 = (((int)(($l0 < (-180.0)))) === 0);
if ($t10) { break 4; }
$l2 = $l2 + (360.0);
break 4;
} while (false);
do {
do {
$t11 = (((int)(($l0 > (0.0)))) === 0);
if ($t11) { break 1; }
$t12 = ($l0 < (180.0));
if ($t12) { break 2; }
} while (false);
$l2 = (($l0 > (-180.0))) ? ((($l0 <= (0.0))) ? ($l2 + (360.0)) : $l2) : $l2;
break 4;
} while (false);
$l8 = $l8 + (360.0);
break 3;
} while (false);
$t13 = (((int)(($l2 < $l8))) === 0);
if ($t13) { break 2; }
$l2 = $l2 + (360.0);
break 2;
} while (false);
$t14 = (((int)(($l8 < $l2))) === 0);
if ($t14) { break 1; }
$l8 = $l8 + (360.0);
} while (false);
$t15 = F22::run(($l5 * $l2) + ($l4 * $l8), 360.0);
$l8 = $t15;
$t16 = (((int)(($l8 < (0.0)))) === 0);
if ($t16) { break 1; }
$l8 = $l8 + (360.0);
$t17 = ($l8 != (360.0));
if ($t17) { break 1; }
$l8 = 0.0;
} while (false);
return $l8;
}
}
