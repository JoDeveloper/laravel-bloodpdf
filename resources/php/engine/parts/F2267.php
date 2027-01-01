<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2267 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l11 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
__storeI64($l11 + 56, $l4);
__storeI64($l11 + 48, $l3);
__storeI32($l11 + 44, $l2);
__storeI32($l11 + 40, $l1);
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 88);
$l12 = $t0;
$t1 = !__ltu64($l10, $l12);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 80);
$t3 = F777::run(($t2 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, ($l11 + 40) & 0xFFFFFFFF);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
$t5 = ($l4 < 1);
if ($t5) { break 2; }
F64::run(($l11 + 40) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t6 = __loadI64($l0 + 8);
$t7 = !__ltu64($t6, 2);
if ($t7) { break 1; }
F1657::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9);
$l10 = 0;
break 4;
} while (false);
$t8 = __loadI32($l0 + 80);
F779::run(($l11 + 8) & 0xFFFFFFFF, $l0, $t8, $l12, ($l11 + 40) & 0xFFFFFFFF, $l9);
$t9 = __loadI32($l11 + 20);
$l13 = $t9;
$t10 = __loadI328U($l11 + 8);
$t11 = $t10;
if ($t11) { break 2; }
do {
$t12 = ($l4 < 1);
if ($t12) { break 1; }
F64::run(($l11 + 40) & 0xFFFFFFFF);
} while (false);
$l10 = $l13;
} while (false);
$t13 = __loadI64($l0 + 112);
$l4 = $t13;
$t14 = !__ltu64($l10, $l4);
if ($t14) { break 3; }
$t15 = __loadI32($l0 + 104);
$l2 = $t15;
do {
$t16 = __loadI64($l0 + 120);
$t17 = ($t16 !== 0);
if ($t17) { break 1; }
__storeI64($l11 + 24, 0);
__storeI64($l11 + 16, $l4);
__storeI32($l11 + 12, 0);
__storeI32($l11 + 8, $l2);
F1276::run(($l11 + 8) & 0xFFFFFFFF, $l4, $l4, 1816380519);
$t18 = __loadI32($l11 + 8);
$l2 = $t18;
$t19 = __loadI64($l11 + 16);
$l4 = $t19;
$t20 = __loadI64($l11 + 24);
__storeI64($l0 + 120, $t20);
__storeI64($l0 + 112, $l4);
__storeI32($l0 + 108, 0);
__storeI32($l0 + 104, $l2);
} while (false);
do {
$l0 = ($l2 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t21 = __loadI64($l0 + 16);
$t22 = ($t21 < 1);
if ($t22) { break 1; }
F64::run($l0);
} while (false);
__storeI64($l0 + 16, $l8);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l5);
break 2;
} while (false);
$t23 = __loadI32($l11 + 16);
$t24 = __loadI64($l11 + 24);
$t25 = __loadI328U($l11 + 32);
$t26 = F1658::run($l0, $t23, $l13, $t24, $t25, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8);
$l10 = $t26;
} while (false);
$__bloodpdfEngineG0 = ($l11 + 64) & 0xFFFFFFFF;
$s0 = $l10;
return $s0;
} while (false);
F48::run(908190259, 53);
throw new \RuntimeException('wasm trap: unreachable');
}
}
