<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1546 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0.0;
do {
do {
do {
do {
do {
$t0 = $l1 & 255;
if ($t0 === 0) { break 3; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 1; } else { break 3; }
} while (false);
$t1 = F1919::run($l6, $l3 - $l5);
$l3 = $l2 + $t1;
$l1 = 0;
break 4;
} while (false);
$l7 = \floor((__fdiv(($l3 + (0.001)), $l5)));
$t2 = (((int)(($l7 >= (2.0)))) === 0);
if ($t2) { break 2; }
$l7 = $l5 + (__fdiv(($l3 - ($l5 * $l7)), ($l7 + (-1.0))));
$l3 = $l2 + ($l7 * (\floor((__fdiv((($l4 - $l2) + (0.005)), $l7)))));
$l2 = $l4 + (0.01);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = (((int)((($l5 + $l3) <= $l2))) === 0);
if ($t3) { break 2; }
$l3 = $l7 + $l3;
continue 1;
}
} while (false);
$l1 = 1;
$l5 = $l7;
break 3;
} while (false);
$t4 = F1919::run($l6, $l3 - $l5);
$l3 = $l2 + $t4;
$l3 = $l3 + ($l5 * (\floor((__fdiv((($l4 - $l3) + (0.005)), $l5)))));
$l1 = 1;
break 2;
} while (false);
$t5 = F1919::run($l6, $l3 - $l5);
$l3 = $l2 + $t5;
$l1 = 0;
} while (false);
__storeI328($l0 + 16, $l1);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l3);
}
}
