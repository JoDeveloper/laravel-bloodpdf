<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1379 {
public static function run($l0) {
$l1 = 0.0;
$l2 = 0.0;
do {
$t0 = F22::run($l0 + (3.141592653589793), 6.283185307179586);
$l0 = $t0;
$t1 = (((int)(($l0 < (0.0)))) === 0);
if ($t1) { break 1; }
$l0 = $l0 + (6.283185307179586);
$t2 = ($l0 != (6.283185307179586));
if ($t2) { break 1; }
$l0 = 0.0;
} while (false);
do {
do {
$l0 = $l0 + (-3.141592653589793);
$t3 = (((int)(($l0 > (1.5707963267948966)))) === 0);
if ($t3) { break 1; }
$l0 = (3.141592653589793) - $l0;
break 2;
} while (false);
$t4 = (((int)(($l0 < (-1.5707963267948966)))) === 0);
if ($t4) { break 1; }
$l0 = (-3.141592653589793) - $l0;
} while (false);
$l1 = $l0 * $l0;
$l2 = $l0 * $l1;
$t5 = $l0 + (__fdiv($l2, (-6.0)));
$l0 = $l1 * $l2;
$t6 = $t5 + (__fdiv($l0, (120.0)));
$l0 = $l1 * $l0;
$t7 = $t6 + (__fdiv($l0, (-5040.0)));
$l0 = $l1 * $l0;
return ($t7 + (__fdiv($l0, (362880.0)))) + (__fdiv(($l1 * $l0), (-39916800.0)));
}
}
