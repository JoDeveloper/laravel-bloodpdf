<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1353 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 232, 0);
__storeI64($l4 + 224, 1);
__storeI32($l4 + 220, 0);
__storeI32($l4 + 216, 263293);
F297::run(($l4 + 160) & 0xFFFFFFFF, $l2, ($l4 + 216) & 0xFFFFFFFF);
$t0 = F302::run(($l4 + 160) & 0xFFFFFFFF, 0.0);
$l5 = $t0;
do {
$t1 = __loadI328U($l4 + 160);
$t2 = ($t1 < 2);
if ($t2) { break 1; }
F292::run(($l4 + 160) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 152, 0);
__storeI64($l4 + 144, 1);
__storeI32($l4 + 140, 0);
__storeI32($l4 + 136, 263119);
$t3 = __loadF64($l3);
$l6 = $t3;
$t4 = __loadF64($l3 + 16);
$l7 = $t4;
F297::run(($l4 + 80) & 0xFFFFFFFF, $l2, ($l4 + 136) & 0xFFFFFFFF);
$t5 = F302::run(($l4 + 80) & 0xFFFFFFFF, 0.0);
$l8 = $t5;
do {
$t6 = __loadI328U($l4 + 80);
$t7 = ($t6 < 2);
if ($t7) { break 1; }
F292::run(($l4 + 80) & 0xFFFFFFFF);
} while (false);
$l5 = $l5 * $l7;
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 4);
__storeI32($l4 + 60, 0);
__storeI32($l4 + 56, 270312);
$t8 = __loadF64($l3 + 8);
$l9 = $t8;
$t9 = __loadF64($l3 + 24);
$l10 = $t9;
F297::run($l4, $l2, ($l4 + 56) & 0xFFFFFFFF);
$l8 = $l10 * ((1.0) - $l8);
$t10 = F302::run($l4, 0.0);
$l11 = $t10;
do {
$t11 = __loadI328U($l4);
$t12 = ($t11 < 2);
if ($t12) { break 1; }
F292::run($l4);
} while (false);
$l12 = $l6 + $l5;
$l5 = $l9 + $l8;
do {
do {
$t13 = (($l1 & 1) === 0);
if ($t13) { break 1; }
$l6 = $l6 + ($l7 * $l11);
$l7 = $l12;
break 2;
} while (false);
$l6 = $l9 + ($l10 * ((1.0) - $l11));
$l7 = $l5;
$l5 = $l12;
} while (false);
__storeF64($l0 + 16, $l6);
__storeF64($l0 + 8, $l7);
__storeF64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
}
}
