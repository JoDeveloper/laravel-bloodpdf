<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1936 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
$t0 = __loadF64($l1);
$l10 = $t0;
$t1 = ($l10 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadI328U($l1 + 12);
$l11 = $t2;
$t3 = ($l11 < 2);
if ($t3) { break 1; }
$t4 = __loadI328U($l1 + 11);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
do {
do {
$t6 = ($l11 !== 2);
if ($t6) { break 1; }
F1381::run(($l9 + 24) & 0xFFFFFFFF, $l2);
F1806::run($l0, ($l9 + 24) & 0xFFFFFFFF, 0);
$t7 = __loadI32($l1 + 8);
F1817::run($l0, $l3, $t7);
break 2;
} while (false);
F1381::run($l9, $l2);
F1806::run($l0, $l9, 0);
do {
$t8 = __loadF64($l3 + 16);
$l12 = $t8;
$t9 = (((int)(($l12 > $l10))) === 0);
if ($t9) { break 1; }
$t10 = __loadF64($l3 + 24);
$l13 = $t10;
$t11 = (((int)(($l13 > $l10))) === 0);
if ($t11) { break 1; }
__storeF64($l9 + 136, $l13 - $l10);
__storeF64($l9 + 128, $l12 - $l10);
$l8 = $l10 * (0.5);
$t12 = __loadF64($l3 + 8);
__storeF64($l9 + 120, $l8 + $t12);
$t13 = __loadF64($l3);
__storeF64($l9 + 112, $l8 + $t13);
F1369::run(($l9 + 48) & 0xFFFFFFFF, $l4, $l8);
$t14 = __loadI32($l1 + 8);
F1798::run($l0, ($l9 + 112) & 0xFFFFFFFF, ($l9 + 48) & 0xFFFFFFFF, $t14, $l10, $l11);
break 2;
} while (false);
$t15 = __loadI32($l1 + 8);
F1938::run($l0, $l5, $l6, $l7, $l8, $t15, $l10, $l11);
} while (false);
F1377::run($l0);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 144) & 0xFFFFFFFF;
}
}
