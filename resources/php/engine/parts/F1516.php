<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1516 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 24, 0);
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
do {
do {
do {
$t0 = ($l3 <= (0.0));
if ($t0) { break 1; }
$t1 = ($l4 <= (0.0));
if ($t1) { break 1; }
$t2 = F375::run($l5, 0.0, $l3 * (0.5));
$l5 = $t2;
$t3 = F375::run($l6, 0.0, $l4 * (0.5));
$l6 = $t3;
$t4 = (((int)(($l5 <= (1.0E-6)))) === 0);
if ($t4) { break 2; }
$t5 = (((int)(($l6 <= (1.0E-6)))) === 0);
if ($t5) { break 2; }
F1272::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l2);
$l3 = $l1 + $l3;
F1273::run(($l7 + 8) & 0xFFFFFFFF, $l3, $l2);
$l4 = $l2 + $l4;
F1273::run(($l7 + 8) & 0xFFFFFFFF, $l3, $l4);
F1273::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l4);
F1274::run(($l7 + 8) & 0xFFFFFFFF);
$t6 = __loadI64($l7 + 24);
__storeI64($l0 + 16, $t6);
$t7 = __loadI64($l7 + 16);
__storeI64($l0 + 8, $t7);
$t8 = __loadI64($l7 + 8);
__storeI64($l0, $t8);
break 3;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$l8 = $l1 + $l5;
F1272::run(($l7 + 8) & 0xFFFFFFFF, $l8, $l2);
$l9 = $l1 + $l3;
$l3 = $l9 - $l5;
F1273::run(($l7 + 8) & 0xFFFFFFFF, $l3, $l2);
$l10 = $l2 + $l6;
F1868::run(($l7 + 8) & 0xFFFFFFFF, $l3, $l10, $l5, $l6, -1.5707963267948966, 0.0);
$l2 = $l2 + $l4;
$l4 = $l2 - $l6;
F1273::run(($l7 + 8) & 0xFFFFFFFF, $l9, $l4);
F1868::run(($l7 + 8) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, 0.0, 1.5707963267948966);
F1273::run(($l7 + 8) & 0xFFFFFFFF, $l8, $l2);
F1868::run(($l7 + 8) & 0xFFFFFFFF, $l8, $l4, $l5, $l6, 1.5707963267948966, 3.141592653589793);
F1273::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l10);
F1868::run(($l7 + 8) & 0xFFFFFFFF, $l8, $l10, $l5, $l6, 3.141592653589793, 4.71238898038469);
F1274::run(($l7 + 8) & 0xFFFFFFFF);
$t9 = __loadI64($l7 + 24);
__storeI64($l0 + 16, $t9);
$t10 = __loadI64($l7 + 16);
__storeI64($l0 + 8, $t10);
$t11 = __loadI64($l7 + 8);
__storeI64($l0, $t11);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
}
}
