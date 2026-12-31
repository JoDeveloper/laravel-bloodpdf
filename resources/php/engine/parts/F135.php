<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F135 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l8 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
F136::run(($l8 + 13) & 0xFFFFFFFF, $l3, $l4);
do {
do {
$t0 = __loadI328U($l8 + 13);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = (((int)(($l5 < (0.999)))) === 0);
if ($t2) { break 2; }
$t3 = F100::run($l0, $l1, 1.0, $l5);
F101::run($l2, $t3);
break 2;
} while (false);
do {
$t4 = __loadI328U($l8 + 14);
$t5 = $t4;
if ($t5) { break 1; }
do {
$t6 = (((int)(($l5 < (0.999)))) === 0);
if ($t6) { break 1; }
$t7 = F100::run($l0, $l1, 1.0, $l5);
F101::run($l2, $t7);
} while (false);
F129::run($l2, $l6, $l7);
break 2;
} while (false);
$t8 = __loadI328U($l8 + 15);
$l5 = $l5 * (__fdiv(((float)$t8), (255.0)));
$t9 = (((int)(($l5 < (0.999)))) === 0);
if ($t9) { break 1; }
$t10 = F100::run($l0, $l1, 1.0, $l5);
F101::run($l2, $t10);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 16) & 0xFFFFFFFF;
}
}
