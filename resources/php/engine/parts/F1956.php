<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1956 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$t0 = F152::run($l2, $l3);
$t1 = F152::run($l1, $t0);
$l4 = $t1;
$t2 = F157::run($l2, $l3);
$t3 = F157::run($l1, $t2);
$l5 = $t3;
$l6 = $l4 + $l5;
$l7 = $l6 * (0.5);
$l8 = 0.0;
$l9 = 0.0;
do {
$l10 = $l4 - $l5;
$t4 = ($l10 <= (1.0E-10));
if ($t4) { break 1; }
$l8 = (($l7 > (0.5))) ? (((2.0) - $l4) - $l5) : $l6;
do {
do {
$t5 = ($l4 != $l1);
if ($t5) { break 1; }
$l2 = ((($l2 < $l3)) ? (6.0) : (0.0)) + (__fdiv(($l2 - $l3), $l10));
break 2;
} while (false);
do {
$t6 = ($l4 != $l2);
if ($t6) { break 1; }
$l2 = (__fdiv(($l3 - $l1), $l10)) + (2.0);
break 2;
} while (false);
$l2 = (__fdiv(($l1 - $l2), $l10)) + (4.0);
} while (false);
$l9 = __fdiv($l10, $l8);
$t7 = F22::run($l2 * (60.0), 360.0);
$l8 = $t7;
$t8 = (((int)(($l8 < (0.0)))) === 0);
if ($t8) { break 1; }
$l8 = $l8 + (360.0);
$t9 = ($l8 != (360.0));
if ($t9) { break 1; }
$l8 = 0.0;
} while (false);
__storeF64($l0 + 16, $l7);
__storeF64($l0, $l8);
__storeF64($l0 + 8, $l9);
}
}
