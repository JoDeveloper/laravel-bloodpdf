<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1804 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
do {
do {
$t0 = $l4 & 255;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 4; } else { break 1; }
} while (false);
$t1 = __loadI64($l1 + 24);
__storeI64($l0 + 24, $t1);
$t2 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t2);
$t3 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t3);
$t4 = __loadI64($l1);
__storeI64($l0, $t4);
__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l3, 64);
break 4;
} while (false);
$l2 = ($l2 + 64) & 0xFFFFFFFF;
F1505::run(($l5 + 64) & 0xFFFFFFFF, $l1, $l2);
F1370::run($l5, $l3, $l2);
$t5 = __loadI64($l5 + 88);
__storeI64($l0 + 24, $t5);
$t6 = __loadI64($l5 + 80);
__storeI64($l0 + 16, $t6);
$t7 = __loadI64($l5 + 72);
__storeI64($l0 + 8, $t7);
$t8 = __loadI64($l5 + 64);
__storeI64($l0, $t8);
__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l5, 64);
break 3;
} while (false);
$l4 = ($l2 + 64) & 0xFFFFFFFF;
F1505::run(($l5 + 160) & 0xFFFFFFFF, $l1, $l4);
F1370::run(($l5 + 96) & 0xFFFFFFFF, $l3, $l4);
$l1 = ($l2 + 32) & 0xFFFFFFFF;
F1505::run(($l5 + 64) & 0xFFFFFFFF, ($l5 + 160) & 0xFFFFFFFF, $l1);
F1370::run($l5, ($l5 + 96) & 0xFFFFFFFF, $l1);
$t9 = __loadI64($l5 + 88);
__storeI64($l0 + 24, $t9);
$t10 = __loadI64($l5 + 80);
__storeI64($l0 + 16, $t10);
$t11 = __loadI64($l5 + 72);
__storeI64($l0 + 8, $t11);
$t12 = __loadI64($l5 + 64);
__storeI64($l0, $t12);
__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l5, 64);
break 2;
} while (false);
$t13 = __loadF64($l1);
$l6 = $t13;
$t14 = __loadF64($l1 + 8);
$l7 = $t14;
$t15 = __loadF64($l2 + 24);
$l8 = $t15;
$t16 = __loadF64($l1 + 16);
$t17 = __loadF64($l2 + 8);
$l9 = $t17;
$t18 = F152::run(0.0, ($l8 + $t16) + $l9);
$l10 = $t18;
$t19 = __loadF64($l2);
$l11 = $t19;
$t20 = __loadF64($l1 + 24);
$t21 = __loadF64($l2 + 16);
$l12 = $t21;
$t22 = F152::run(0.0, ($l11 + $t20) + $l12);
$l13 = $t22;
F1732::run($l5, $l3, ($l8 + (($l11 + $l9) + $l12)) * (0.25));
__storeF64($l0 + 24, $l13);
__storeF64($l0 + 16, $l10);
__storeF64($l0 + 8, $l7 - $l11);
__storeF64($l0, $l6 - $l8);
__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l5, 64);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
}
}
