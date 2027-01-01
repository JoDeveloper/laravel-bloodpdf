<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1958 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l5 = 0.0;
do {
$t0 = F22::run($l1, 360.0);
$l4 = $t0;
$t1 = (((int)(($l4 < (0.0)))) === 0);
if ($t1) { break 1; }
$l4 = $l4 + (360.0);
$t2 = ($l4 != (360.0));
if ($t2) { break 1; }
$l4 = 0.0;
} while (false);
$t3 = F375::run($l2, 0.0, 1.0);
$l2 = $t3;
$t4 = F375::run($l3, 0.0, 1.0);
$l1 = $t4;
do {
do {
$t5 = ($l2 != (0.0));
if ($t5) { break 1; }
$l4 = $l1;
$l2 = $l1;
break 2;
} while (false);
$l3 = __fdiv($l4, (360.0));
do {
do {
$t6 = (((int)(($l1 < (0.5)))) === 0);
if ($t6) { break 1; }
$l2 = $l1 * ($l2 + (1.0));
break 2;
} while (false);
$l2 = ($l2 + $l1) - ($l2 * $l1);
} while (false);
$l5 = ($l1 + $l1) - $l2;
$t7 = F2129::run($l5, $l2, $l3 + (0.3333333333333333));
$l1 = $t7;
$t8 = F2129::run($l5, $l2, $l3);
$l4 = $t8;
$t9 = F2129::run($l5, $l2, $l3 + (-0.3333333333333333));
$l2 = $t9;
} while (false);
__storeF64($l0 + 16, $l2);
__storeF64($l0 + 8, $l4);
__storeF64($l0, $l1);
}
}
