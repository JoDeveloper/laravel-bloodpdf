<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F774 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l8 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__storeI64($l8 + 56, $l4);
__storeI64($l8 + 48, $l3);
__storeI32($l8 + 44, $l2);
__storeI32($l8 + 40, $l1);
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 88);
$l9 = $t0;
$t1 = !__ltu64($l7, $l9);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 80);
$t3 = F775::run(($t2 + (__mul32((($l7 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, ($l8 + 40) & 0xFFFFFFFF);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
$t5 = ($l4 < 1);
if ($t5) { break 2; }
F64::run(($l8 + 40) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t6 = __loadI64($l0 + 8);
$t7 = !__ltu64($t6, 2);
if ($t7) { break 1; }
F776::run($l0, $l1, $l2, $l3, $l4, $l5, $l6);
$l7 = 0;
break 4;
} while (false);
$t8 = __loadI32($l0 + 80);
F777::run(($l8 + 8) & 0xFFFFFFFF, $l0, $t8, $l9, ($l8 + 40) & 0xFFFFFFFF, $l6);
$t9 = __loadI32($l8 + 20);
$l10 = $t9;
$t10 = __loadI328U($l8 + 8);
$t11 = $t10;
if ($t11) { break 2; }
do {
$t12 = ($l4 < 1);
if ($t12) { break 1; }
F64::run(($l8 + 40) & 0xFFFFFFFF);
} while (false);
$l7 = $l10;
} while (false);
$t13 = __loadI64($l0 + 112);
$l4 = $t13;
$t14 = !__ltu64($l7, $l4);
if ($t14) { break 3; }
$t15 = __loadI32($l0 + 104);
$l2 = $t15;
do {
$t16 = __loadI64($l0 + 120);
$t17 = ($t16 !== 0);
if ($t17) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l4);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l2);
F528::run(($l8 + 8) & 0xFFFFFFFF, $l4, $l4, 1816380519);
$t18 = __loadI32($l8 + 8);
$l2 = $t18;
$t19 = __loadI64($l8 + 16);
$l4 = $t19;
$t20 = __loadI64($l8 + 24);
__storeI64($l0 + 120, $t20);
__storeI64($l0 + 112, $l4);
__storeI32($l0 + 108, 0);
__storeI32($l0 + 104, $l2);
} while (false);
__storeI32((($l2 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l5);
break 2;
} while (false);
$t21 = __loadI32($l8 + 16);
$t22 = __loadI64($l8 + 24);
$t23 = __loadI328U($l8 + 32);
$t24 = F778::run($l0, $t21, $l10, $t22, $t23, $l1, $l2, $l3, $l4, $l5);
$l7 = $t24;
} while (false);
$__bloodpdfEngineG0 = ($l8 + 64) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F48::run(908190259, 53);
throw new \RuntimeException('wasm trap: unreachable');
}
}
